<?php

namespace App\Admin\Repositories\Notification;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface NotificationRepositoryInterface extends EloquentRepositoryInterface
{
    public function getByEmployeeAndPaginate($employeeId);
    public function getByCustomerAndPaginate($customerId);
}
