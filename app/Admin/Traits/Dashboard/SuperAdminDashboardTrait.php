<?php

namespace App\Admin\Traits\Dashboard;

use App\Enums\Order\OrderStatus;
use App\Enums\Payment\PaymentStatus;
use App\Enums\Service\ServiceType;
use App\Enums\TaskStatus;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\Material;
use App\Models\Order;
use App\Models\MaintenanceOrder;
use App\Models\RepairOrder;
use App\Models\WarrantyOrder;
use App\Models\OrderTask;
use App\Models\Review;
use Carbon\Carbon;

trait SuperAdminDashboardTrait
{
    protected function handleSuperAdminDashboard($admin, array $data)
    {
        if ($admin->roles->contains('name', 'superAdmin')) {
            $fromDate = request('from_date') ? Carbon::parse(request('from_date'))->startOfDay() : null;
            $toDate = request('to_date') ? Carbon::parse(request('to_date'))->endOfDay() : Carbon::now()->endOfDay();

            // ========== BUSINESS DATA ==========
            // Khách hàng mới
            $newCustomersQuery = Customer::query();
            if ($fromDate) {
                $newCustomersQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $newCustomersQuery->where('created_at', '<=', $toDate);
            }
            $newCustomersCount = $newCustomersQuery->count();

            // Đánh giá
            $reviewsQuery = Review::query();
            if ($fromDate) {
                $reviewsQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $reviewsQuery->where('created_at', '<=', $toDate);
            }
            $reviews = $reviewsQuery->get();

            $totalReview = $reviews->count();
            $warrantyReview = $reviews->where('type', ServiceType::Warranty->value)->count();
            $repairReview = $reviews->where('type', ServiceType::Repair->value)->count();
            $maintenanceReview = $reviews->where('type', ServiceType::Maintenance->value)->count();
            $avgRating = $reviews->avg('rating');
            $avgRatingWarranty = $reviews->where('type', ServiceType::Warranty->value)->avg('rating');
            $avgRatingRepair = $reviews->where('type', ServiceType::Repair->value)->avg('rating');
            $avgRatingMaintenance = $reviews->where('type', ServiceType::Maintenance->value)->avg('rating');

            // Đơn hàng thông thường (Order)
            $pendingOrdersQuery = Order::query()->where('status', 'pending');
            if ($fromDate) {
                $pendingOrdersQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $pendingOrdersQuery->where('created_at', '<=', $toDate);
            }
            $pendingOrdersCount = $pendingOrdersQuery->count();

            $approvedOrdersQuery = Order::query()->where('status', OrderStatus::Processing->value);
            if ($fromDate) {
                $approvedOrdersQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $approvedOrdersQuery->where('created_at', '<=', $toDate);
            }
            $approvedOrdersCount = $approvedOrdersQuery->count();

            $rejectedOrdersQuery = Order::query()->where('status', OrderStatus::Rejected->value);
            if ($fromDate) {
                $rejectedOrdersQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $rejectedOrdersQuery->where('created_at', '<=', $toDate);
            }
            $rejectedOrdersCount = $rejectedOrdersQuery->count();

            $completedOrdersQuery = Order::query()->where('status', OrderStatus::Completed->value);
            if ($fromDate) {
                $completedOrdersQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $completedOrdersQuery->where('created_at', '<=', $toDate);
            }
            $completedOrdersCount = $completedOrdersQuery->count();

            // Commission data
            $totalCommissionQuery = Order::query()->whereIn('status', [OrderStatus::Completed->value, OrderStatus::Processing->value]);
            if ($fromDate) {
                $totalCommissionQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $totalCommissionQuery->where('created_at', '<=', $toDate);
            }
            $totalCommissionAmount = $totalCommissionQuery->sum('commission');

            $unpaidCommissionQuery = Order::query()->whereIn('status', [OrderStatus::Pending->value]);
            if ($fromDate) {
                $unpaidCommissionQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $unpaidCommissionQuery->where('created_at', '<=', $toDate);
            }
            $unpaidCommissionAmount = $unpaidCommissionQuery->sum('commission');

            $paidCommissionQuery = Order::query()->whereIn('status', [OrderStatus::Completed->value, OrderStatus::Processing->value]);
            if ($fromDate) {
                $paidCommissionQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $paidCommissionQuery->where('created_at', '<=', $toDate);
            }
            $paidCommissionCount = $paidCommissionQuery->count();

            $unpaidCommissionQuery = Order::query()->whereIn('status', [OrderStatus::Rejected->value, OrderStatus::Pending->value]);
            if ($fromDate) {
                $unpaidCommissionQuery->whereBetween('created_at', [$fromDate, $toDate]);
            } else {
                $unpaidCommissionQuery->where('created_at', '<=', $toDate);
            }
            $unpaidCommissionCount = $unpaidCommissionQuery->count();

            // ========== ACCOUNTING DATA ==========
            // Lấy tất cả các loại đơn hàng
            $warrantyOrdersQuery = WarrantyOrder::whereBetween('created_at', [$fromDate ?? Carbon::now()->startOfMonth(), $toDate]);
            $warrantyOrders = $warrantyOrdersQuery->get();

            $repairOrdersQuery = RepairOrder::whereBetween('created_at', [$fromDate ?? Carbon::now()->startOfMonth(), $toDate]);
            $repairOrders = $repairOrdersQuery->get();

            $maintenanceOrdersQuery = MaintenanceOrder::whereBetween('created_at', [$fromDate ?? Carbon::now()->startOfMonth(), $toDate]);
            $maintenanceOrders = $maintenanceOrdersQuery->get();

            $ordersQuery = Order::whereBetween('created_at', [$fromDate ?? Carbon::now()->startOfMonth(), $toDate]);
            $orders = $ordersQuery->get();

            // Tính tổng doanh thu từ tất cả các loại đơn hàng
            $totalRevenue = 0;
            $totalRevenue += $warrantyOrders->sum('total_amount');
            $totalRevenue += $repairOrders->sum('total_amount');
            $totalRevenue += $maintenanceOrders->sum('total_amount');
            $totalRevenue += $orders->sum('total_amount');

            // Thống kê công nợ theo trạng thái thanh toán
            $paidAmount = 0;
            $unpaidAmount = 0;
            $paidOrdersCount = 0;
            $unpaidOrdersCount = 0;

            // Warranty Orders
            foreach ($warrantyOrders as $order) {
                if ($order->payment_status == PaymentStatus::PAID->value) {
                    $paidAmount += $order->total_amount;
                    $paidOrdersCount++;
                } else {
                    $unpaidAmount += $order->total_amount;
                    $unpaidOrdersCount++;
                }
            }

            // Repair Orders
            foreach ($repairOrders as $order) {
                if ($order->payment_status == PaymentStatus::PAID->value) {
                    $paidAmount += $order->total_amount;
                    $paidOrdersCount++;
                } else {
                    $unpaidAmount += $order->total_amount;
                    $unpaidOrdersCount++;
                }
            }

            // Maintenance Orders
            foreach ($maintenanceOrders as $order) {
                if ($order->payment_status == PaymentStatus::PAID->value) {
                    $paidAmount += $order->total_amount;
                    $paidOrdersCount++;
                } else {
                    $unpaidAmount += $order->total_amount;
                    $unpaidOrdersCount++;
                }
            }

            // Orders
            foreach ($orders as $order) {
                if ($order->payment_status == PaymentStatus::PAID->value) {
                    $paidAmount += $order->total_amount;
                    $paidOrdersCount++;
                } else {
                    $unpaidAmount += $order->total_amount;
                    $unpaidOrdersCount++;
                }
            }

            // Tổng số hóa đơn đã hoàn thành
            $completedOrdersCount = 0;
            $completedOrdersCount += $warrantyOrders->where('payment_status', PaymentStatus::PAID->value)->count();
            $completedOrdersCount += $repairOrders->where('payment_status', PaymentStatus::PAID->value)->count();
            $completedOrdersCount += $maintenanceOrders->where('payment_status', PaymentStatus::PAID->value)->count();
            $completedOrdersCount += $orders->where('payment_status', PaymentStatus::PAID->value)->count();

            // Tổng số đơn hàng
            $totalOrdersCount = $warrantyOrders->count() + $repairOrders->count() + $maintenanceOrders->count() + $orders->count();

            // Doanh thu theo loại đơn hàng
            $warrantyRevenue = $warrantyOrders->sum('total_amount');
            $repairRevenue = $repairOrders->sum('total_amount');
            $maintenanceRevenue = $maintenanceOrders->sum('total_amount');
            $orderRevenue = $orders->sum('total_amount');

            // ========== PRODUCTION DATA ==========
            // Thống kê theo trạng thái sản xuất
            $pendingProductionCount = 0;
            $completedProductionCount = 0;

            // Warranty Orders
            $pendingProductionCount += $warrantyOrders->where('is_production_done', 0)->count();
            $completedProductionCount += $warrantyOrders->where('is_production_done', 1)->count();

            // Repair Orders
            $pendingProductionCount += $repairOrders->where('is_production_done', 0)->count();
            $completedProductionCount += $repairOrders->where('is_production_done', 1)->count();

            // Maintenance Orders
            $pendingProductionCount += $maintenanceOrders->where('is_production_done', 0)->count();
            $completedProductionCount += $maintenanceOrders->where('is_production_done', 1)->count();

            // Số lượng đơn theo loại
            $warrantyOrdersCount = $warrantyOrders->count();
            $repairOrdersCount = $repairOrders->count();
            $maintenanceOrdersCount = $maintenanceOrders->count();

            // Số lượng đơn chưa xử lý theo loại
            $pendingWarrantyCount = $warrantyOrders->where('is_production_done', 0)->count();
            $pendingRepairCount = $repairOrders->where('is_production_done', 0)->count();
            $pendingMaintenanceCount = $maintenanceOrders->where('is_production_done', 0)->count();

            // ========== WAREHOUSE DATA ==========
            $totalMaterials = Material::count();
            $inStockMaterials = Material::where('stock', '>', 0)->count();
            $lowStockMaterials = Material::whereColumn('stock', '<', 'warning_level')
                ->where('stock', '>', 0)
                ->count();
            $outOfStockMaterials = Material::where('stock', 0)->count();

            // ========== STAFF DATA ==========
            $totalAdmins = Admin::count();
            $activeAdmins = Admin::where('is_active', 1)->count();
            $inactiveAdmins = Admin::where('is_active', 0)->count();

            // ========== TASK DATA ==========
            $totalTasks = OrderTask::count();
            $completedTasks = OrderTask::where('status', TaskStatus::Completed->value)->count();
            $pendingTasks = OrderTask::where('status', TaskStatus::NotProcessed->value)->count();
            $inProgressTasks = OrderTask::where('status', TaskStatus::Processing->value)->count();

            // ========== COMPREHENSIVE DATA ARRAY ==========
            $data = [
                // Business Data
                'newCustomersCount' => $newCustomersCount,
                'totalCommissionAmount' => $totalCommissionAmount,
                'unpaidCommissionAmount' => $unpaidCommissionAmount,
                'orderStatusCount' => [$approvedOrdersCount, $completedOrdersCount, $rejectedOrdersCount, $pendingOrdersCount],
                'commissionCount' => [$paidCommissionCount, $unpaidCommissionCount],
                'totalReview' => $totalReview,
                'warrantyReview' => $warrantyReview,
                'repairReview' => $repairReview,
                'maintenanceReview' => $maintenanceReview,
                'avgRating' => $avgRating,
                'avgRatingWarranty' => $avgRatingWarranty,
                'avgRatingRepair' => $avgRatingRepair,
                'avgRatingMaintenance' => $avgRatingMaintenance,

                // Accounting Data
                'totalRevenue' => $totalRevenue,
                'paidAmount' => $paidAmount,
                'unpaidAmount' => $unpaidAmount,
                'paidOrdersCount' => $paidOrdersCount,
                'unpaidOrdersCount' => $unpaidOrdersCount,
                'completedOrdersCount' => $completedOrdersCount,
                'totalOrdersCount' => $totalOrdersCount,
                'warrantyRevenue' => $warrantyRevenue,
                'repairRevenue' => $repairRevenue,
                'maintenanceRevenue' => $maintenanceRevenue,
                'orderRevenue' => $orderRevenue,

                // Production Data
                'pendingProductionCount' => $pendingProductionCount,
                'completedProductionCount' => $completedProductionCount,
                'warrantyOrdersCount' => $warrantyOrdersCount,
                'repairOrdersCount' => $repairOrdersCount,
                'maintenanceOrdersCount' => $maintenanceOrdersCount,
                'pendingWarrantyCount' => $pendingWarrantyCount,
                'pendingRepairCount' => $pendingRepairCount,
                'pendingMaintenanceCount' => $pendingMaintenanceCount,

                // Warehouse Data
                'totalMaterials' => $totalMaterials,
                'inStockMaterials' => $inStockMaterials,
                'lowStockMaterials' => $lowStockMaterials,
                'outOfStockMaterials' => $outOfStockMaterials,

                // Staff Data
                'totalAdmins' => $totalAdmins,
                'activeAdmins' => $activeAdmins,
                'inactiveAdmins' => $inactiveAdmins,

                // Task Data
                'totalTasks' => $totalTasks,
                'completedTasks' => $completedTasks,
                'pendingTasks' => $pendingTasks,
                'inProgressTasks' => $inProgressTasks,

                // Common Data
                'fromDate' => $fromDate,
                'toDate' => $toDate,
                'orders' => $orders,
                'notAsignOrderTask' => isset($data['notAsignOrderTask']) ? $data['notAsignOrderTask'] : [],
            ];

            return view($this->view['index'], compact('data'));
        }

        return null;
    }
}
