<?php

namespace App\Admin\DataTables\Notification;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Notification\NotificationRepositoryInterface;
use App\Enums\Notification\NotificationStatus;
use Illuminate\Database\Eloquent\Builder;

class BaseNotificationDataTable extends BaseDataTable
{

    protected $nameTable = 'notificationTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        NotificationRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }
    protected function setColumnSearch()
    {
        if (!isSuperAdmin()) {
            $this->columnAllSearch = [1, 2, 3, 4];

            $this->columnSearchDate = [4];
        } else {
            $this->columnAllSearch = [1, 2, 3, 4, 5];

            $this->columnSearchDate = [5];
        }
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.notifications.datatable.action',
            'checkbox' => 'admin.notifications.datatable.checkbox',
            'avatar' => 'admin.notifications.datatable.avatar',
            'customer' => 'admin.notifications.datatable.customer',
            'admin' => 'admin.notifications.datatable.admin',
        ];
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'created_at' => '{{ format_date($created_at, "d-m-Y") }}',
            'customer' => $this->view['customer'],
            'admin' => $this->view['admin'],
        ];
    }

    public function query(): Builder
    {
        return $this->repository->getByQueryBuilder([], ['admin', 'customer']);
    }

    protected function setCustomColumns(): void {}

    protected function setCustomAddColumns(): void
    {
        $this->customAddColumns = [
            'checkbox' => $this->view['checkbox'],
            'avatar' => $this->view['avatar'],
            'action' => $this->view['action'],
        ];
    }

    protected function setCustomRawColumns(): void
    {
        $this->customRawColumns = ['status', 'avatar', 'action', 'checkbox', 'customer', 'admin'];
    }

    public function setCustomFilterColumns(): void
    {
        $this->customFilterColumns = [
            'customer' => function ($query, $keyword) {
                $query->whereHas('customer', function ($subQuery) use ($keyword) {
                    $subQuery->where('customer_firstname', 'like', '%' . $keyword . '%')
                        ->orWhere('customer_lastname', 'like', '%' . $keyword . '%')
                        ->orWhere('customer_phone', 'like', '%' . $keyword . '%')
                        ->orWhere('customer_email', 'like', '%' . $keyword . '%');
                });
            },
            'admin' => function ($query, $keyword) {
                $query->whereHas('admin', function ($subQuery) use ($keyword) {
                    $subQuery->where('firstname', 'like', '%' . $keyword . '%')
                        ->orWhere('lastname', 'like', '%' . $keyword . '%')
                        ->orWhere('phone', 'like', '%' . $keyword . '%')
                        ->orWhere('email', 'like', '%' . $keyword . '%');
                });
            },
        ];
    }
}
