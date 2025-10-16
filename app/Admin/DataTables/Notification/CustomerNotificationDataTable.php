<?php

namespace App\Admin\DataTables\Notification;

use Illuminate\Database\Eloquent\Builder;

class CustomerNotificationDataTable extends BaseNotificationDataTable
{
    public function query(): Builder
    {
        $query = $this->repository->getByQueryBuilder([], ['admin', 'customer'])->where('customer_id', '!=', null);

        return $query;
    }

    protected function setCustomColumns(): void
    {
        $config = config('datatables_columns.notification');
        unset($config['admin']);
        $this->customColumns = $config;
    }
}
