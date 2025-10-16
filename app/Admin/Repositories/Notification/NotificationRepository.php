<?php

namespace App\Admin\Repositories\Notification;

use App\Admin\Repositories\EloquentRepository;
use App\Models\Notification;

class NotificationRepository extends EloquentRepository implements NotificationRepositoryInterface
{

    public function getModel(): string
    {
        return Notification::class;
    }

    public function getByEmployeeAndPaginate($employeeId)
    {
        return $this->model->where('employee_id', $employeeId)->orderBy('created_at', 'DESC')->paginate(10);
    }

    public function getByCustomerAndPaginate($customerId)
    {
        return $this->model->where('customer_id', $customerId)->orderBy('created_at', 'DESC')->paginate(10);
    }

    public function paginateAdmin($adminId, $limit = 10)
    {
        return $this->model->where('admin_id', $adminId)->orderBy('created_at', 'DESC')->paginate($limit);
    }
}
