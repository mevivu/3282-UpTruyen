<?php

namespace App\Admin\Http\Controllers\Dashboard;

use App\Admin\Http\Controllers\Controller;
use App\Enums\TaskStatus;
use App\Models\OrderTask;
use App\Admin\Traits\Dashboard\ProductionDashboardTrait;
use App\Admin\Traits\Dashboard\ProcurementDashboardTrait;
use App\Admin\Traits\Dashboard\AccountingDashboardTrait;
use App\Admin\Traits\Dashboard\RdDashboardTrait;
use App\Admin\Traits\Dashboard\WarehouseDashboardTrait;
use App\Admin\Traits\Dashboard\BusinessStaffDashboardTrait;
use App\Admin\Traits\Dashboard\BusinessManagerDashboardTrait;
use App\Admin\Traits\Dashboard\SuperAdminDashboardTrait;
use DB;

class DashboardController extends Controller
{
    use ProductionDashboardTrait,
        ProcurementDashboardTrait,
        AccountingDashboardTrait,
        RdDashboardTrait,
        WarehouseDashboardTrait,
        BusinessStaffDashboardTrait,
        BusinessManagerDashboardTrait,
        SuperAdminDashboardTrait;
    public function getView()
    {
        return [
            'businessStaff' => 'admin.dashboard.business-staff',
            'businessManager' => 'admin.dashboard.business-manager',
            'warehouseStaff' => 'admin.dashboard.warehouse-staff',
            'warehouseManager' => 'admin.dashboard.warehouse-manager',
            'productionStaff' => 'admin.dashboard.production-staff',
            'productionManager' => 'admin.dashboard.production-manager',
            'procurementStaff' => 'admin.dashboard.procurement-staff',
            'procurementManager' => 'admin.dashboard.procurement-manager',
            'accountingStaff' => 'admin.dashboard.accounting-staff',
            'accountingManager' => 'admin.dashboard.accounting-manager',
            'rdStaff' => 'admin.dashboard.rd-staff',
            'rdManager' => 'admin.dashboard.rd-manager',
            'index' => 'admin.dashboard.index'
        ];
    }

    public function index()
    {
        $data = [];

        $admin = auth('admin')->user();

        // Lấy số lượng task chưa được xử lý theo bộ phận
        $notAsignOrderTask = [];

        if (!isSuperAdmin()) {
            $currentUserRoles = $admin->roles->pluck('name')->toArray();

            // Kiểm tra nếu là các role trưởng phòng
            $managerRoles = [
                'businessManager' => 'business',
                'productionManager' => 'production',
                'warehouseManager' => 'warehouse',
                'procurementManager' => 'procurement',
                'accountingManager' => 'accounting',
                'rdManager' => 'rd'
            ];
            $isManager = false;
            foreach ($managerRoles as $managerRole => $departmentCode) {
                if (in_array($managerRole, $currentUserRoles)) {
                    // Trưởng phòng thì đếm các task theo role_name
                    $notAsignOrderTask = OrderTask::where('role_name', $departmentCode)
                        ->where('status', TaskStatus::NotProcessed->value)
                        ->get();
                    $data['notAsignOrderTask'] = $notAsignOrderTask;
                    $isManager = true;
                    break;
                }
            }

            // Nếu không phải trưởng phòng thì là staff, chỉ đếm task của mình
            if (!$isManager) {
                $notAsignOrderTask = OrderTask::where('admin_id', $admin->id)
                    ->where('status', TaskStatus::NotProcessed->value)
                    ->get();
                $data['notAsignOrderTask'] = $notAsignOrderTask;
            }
        } else {
            // SuperAdmin thì đếm tất cả
            $notAsignOrderTask = OrderTask::where('status', TaskStatus::NotProcessed->value)->get();
            $data['notAsignOrderTask'] = $notAsignOrderTask;
        }


        $response = $this->handleProductionDashboard($admin, $data);
        if ($response) return $response;

        $response = $this->handleProcurementDashboard($admin, $data);
        if ($response) return $response;

        $response = $this->handleAccountingDashboard($admin, $data);
        if ($response) return $response;

        $response = $this->handleRdDashboard($admin, $data);
        if ($response) return $response;

        $response = $this->handleWarehouseDashboard($admin, $data);
        if ($response) return $response;


        $response = $this->handleBusinessStaffDashboard($admin, $data);
        if ($response) return $response;

        $response = $this->handleBusinessManagerDashboard($admin, $data);
        if ($response) return $response;

        $response = $this->handleSuperAdminDashboard($admin, $data);
        if ($response) return $response;
        return view($this->view['index'], compact('data'));
    }
}
