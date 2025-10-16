<?php

namespace App\Admin\Traits\Dashboard;

trait RdDashboardTrait
{
    protected function handleRdDashboard($admin, array $data)
    {
        if ($admin->roles->contains('name', 'rdStaff') || $admin->roles->contains('name', 'rdManager')) {
            return view($this->view['rdStaff'], compact('data'));
        }

        return null;
    }
}
