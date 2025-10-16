<?php

namespace App\Admin\Traits\Dashboard;

use App\Enums\Payment\PaymentStatus;
use App\Models\MaintenanceOrder;
use App\Models\Order;
use App\Models\RepairOrder;
use App\Models\WarrantyOrder;
use Carbon\Carbon;

trait AccountingDashboardTrait
{
    protected function handleAccountingDashboard($admin, array $data)
    {
        if ($admin->roles->contains('name', 'accountingStaff') || $admin->roles->contains('name', 'accountingManager')) {
            $adminId = $admin->id;
            $isStaff = $admin->roles->contains('name', 'accountingStaff');

            $fromDate = request('from_date') ? Carbon::parse(request('from_date'))->startOfDay() : Carbon::now()->startOfMonth();
            $toDate = request('to_date') ? Carbon::parse(request('to_date'))->endOfDay() : Carbon::now()->endOfDay();

            // Lấy các đơn hàng theo kế toán (chỉ lọc theo accountant_id nếu là Staff)
            $warrantyOrdersQuery = WarrantyOrder::whereBetween('created_at', [$fromDate, $toDate]);
            if ($isStaff) {
                $warrantyOrdersQuery->where('accountant_id', $adminId);
            }
            $warrantyOrders = $warrantyOrdersQuery->get();

            $repairOrdersQuery = RepairOrder::whereBetween('created_at', [$fromDate, $toDate]);
            if ($isStaff) {
                $repairOrdersQuery->where('accountant_id', $adminId);
            }
            $repairOrders = $repairOrdersQuery->get();

            $maintenanceOrdersQuery = MaintenanceOrder::whereBetween('created_at', [$fromDate, $toDate]);
            if ($isStaff) {
                $maintenanceOrdersQuery->where('accountant_id', $adminId);
            }
            $maintenanceOrders = $maintenanceOrdersQuery->get();

            // Lấy các đơn hàng thông thường (Order)
            $orders = Order::whereBetween('created_at', [$fromDate, $toDate])
                ->get();

            // Tính tổng doanh thu từ các đơn hàng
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
            $completedOrdersCount += $warrantyOrders->where('is_accounting_done', 1)->count();
            $completedOrdersCount += $repairOrders->where('is_accounting_done', 1)->count();
            $completedOrdersCount += $maintenanceOrders->where('is_accounting_done', 1)->count();
            $completedOrdersCount += $orders->where('is_accounting_done', 1)->count();

            // Tổng số đơn hàng
            $totalOrdersCount = $warrantyOrders->count() + $repairOrders->count() + $maintenanceOrders->count() + $orders->count();

            // Doanh thu theo loại đơn hàng
            $warrantyRevenue = $warrantyOrders->sum('total_amount');
            $repairRevenue = $repairOrders->sum('total_amount');
            $maintenanceRevenue = $maintenanceOrders->sum('total_amount');
            $orderRevenue = $orders->sum('total_amount');

            $data = [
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
                'fromDate' => $fromDate,
                'toDate' => $toDate,
                'notAsignOrderTask' => isset($data['notAsignOrderTask']) ? $data['notAsignOrderTask'] : [],
            ];
            return view($this->view['accountingStaff'], compact('data'));
        }

        return null;
    }
}
