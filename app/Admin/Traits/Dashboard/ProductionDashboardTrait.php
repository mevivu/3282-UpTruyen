<?php

namespace App\Admin\Traits\Dashboard;

use App\Models\MaintenanceOrder;
use App\Models\Order;
use App\Models\RepairOrder;
use App\Models\WarrantyOrder;
use Carbon\Carbon;

trait ProductionDashboardTrait
{
    protected function handleProductionDashboard($admin, array $data)
    {
        if ($admin->roles->contains('name', 'productionStaff') || $admin->roles->contains('name', 'productionManager')) {
            $adminId = $admin->id;
            $isStaff = $admin->roles->contains('name', 'productionStaff');

            $fromDate = request('from_date') ? Carbon::parse(request('from_date'))->startOfDay() : Carbon::now()->startOfMonth();
            $toDate = request('to_date') ? Carbon::parse(request('to_date'))->endOfDay() : Carbon::now()->endOfDay();

            // Lấy các đơn hàng theo sản xuất (chỉ lọc theo production_id nếu là Staff)
            $warrantyOrdersQuery = WarrantyOrder::whereBetween('created_at', [$fromDate, $toDate]);
            if ($isStaff) {
                $warrantyOrdersQuery->where('production_id', $adminId);
            }
            $warrantyOrders = $warrantyOrdersQuery->get();

            $repairOrdersQuery = RepairOrder::whereBetween('created_at', [$fromDate, $toDate]);
            if ($isStaff) {
                $repairOrdersQuery->where('production_id', $adminId);
            }
            $repairOrders = $repairOrdersQuery->get();

            $maintenanceOrdersQuery = MaintenanceOrder::whereBetween('created_at', [$fromDate, $toDate]);
            if ($isStaff) {
                $maintenanceOrdersQuery->where('production_id', $adminId);
            }
            $maintenanceOrders = $maintenanceOrdersQuery->get();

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

            // Tổng số đơn hàng
            $totalOrdersCount = $warrantyOrders->count() + $repairOrders->count() + $maintenanceOrders->count();

            // Số lượng đơn theo loại
            $warrantyOrdersCount = $warrantyOrders->count();
            $repairOrdersCount = $repairOrders->count();
            $maintenanceOrdersCount = $maintenanceOrders->count();

            // Số lượng đơn chưa xử lý theo loại
            $pendingWarrantyCount = $warrantyOrders->where('is_production_done', 0)->count();
            $pendingRepairCount = $repairOrders->where('is_production_done', 0)->count();
            $pendingMaintenanceCount = $maintenanceOrders->where('is_production_done', 0)->count();

            $data = [
                'pendingProductionCount' => $pendingProductionCount,
                'completedProductionCount' => $completedProductionCount,
                'totalOrdersCount' => $totalOrdersCount,
                'warrantyOrdersCount' => $warrantyOrdersCount,
                'repairOrdersCount' => $repairOrdersCount,
                'maintenanceOrdersCount' => $maintenanceOrdersCount,
                'pendingWarrantyCount' => $pendingWarrantyCount,
                'pendingRepairCount' => $pendingRepairCount,
                'pendingMaintenanceCount' => $pendingMaintenanceCount,
                'fromDate' => $fromDate,
                'toDate' => $toDate,
                'notAsignOrderTask' => isset($data['notAsignOrderTask']) ? $data['notAsignOrderTask'] : [],
            ];
            return view($this->view['productionStaff'], compact('data'));
        }

        return null;
    }
}
