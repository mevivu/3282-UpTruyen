<?php

namespace App\Admin\DataTables\Notification;

use Illuminate\Database\Eloquent\Builder;

class EmployeeNotificationDataTable extends BaseNotificationDataTable
{
    public function query(): Builder
    {
        $query = $this->repository->getByQueryBuilder([], ['admin', 'customer'])
            ->where('admin_id', '!=', null)
            ->whereHas('admin.roles', function ($subQuery) {
                $subQuery->where('name', '!=', 'superAdmin');
            });

        return $query;
    }

    protected function setCustomColumns(): void
    {
        $config = config('datatables_columns.notification');
        unset($config['customer']);
        $this->customColumns = $config;
    }
}
