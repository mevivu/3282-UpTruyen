<?php

namespace App\Admin\Traits\Dashboard;

trait ProcurementDashboardTrait
{
    protected function handleProcurementDashboard($admin, array $data)
    {
        if ($admin->roles->contains('name', 'procurementStaff') || $admin->roles->contains('name', 'procurementManager')) {
            return view($this->view['procurementStaff'], compact('data'));
        }

        return null;
    }
}
