<?php

namespace App\Admin\DataTables\Order;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Order\OrderRepositoryInterface;
use App\Enums\Order\OrderType;
use App\Enums\Order\OrderStatus;

class OrderDataTable extends BaseDataTable
{
    protected $nameTable = 'orderTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        OrderRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.order.datatable.action',
            'type' => 'admin.order.datatable.type',
            'status' => 'admin.order.datatable.status',
            'admin' => 'admin.order.datatable.admin',
            'customer' => 'admin.order.datatable.customer',
            'vehicle' => 'admin.order.datatable.vehicle',
        ];
    }

    public function setColumnSearch(): void
    {
        $this->columnAllSearch = [0, 1, 2, 3, 4, 5, 6, 7, 8];
        $this->columnSearchSelect = [
            [
                'column' => 3,
                'data' => OrderType::asSelectArray(),
            ],
            [
                'column' => 7,
                'data' => OrderStatus::asSelectArray(),
            ]
        ];
        $this->columnSearchDate = [6, 8];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], ['admin', 'customer', 'vehicle']);

        if (isEmployee()) {
            $query->where('admin_id', auth('admin')->id());
        }

        return $query;
    }

    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.order');
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'created_at' => '{{ format_date($created_at, "d-m-Y") }}',
            'delivery_time' => '{{ $delivery_time ? format_date($delivery_time, "d-m-Y H:i") : "-" }}',
            'commission' => '{{ format_price($commission) }}',
            'type' => $this->view['type'],
            'status' => $this->view['status'],
            'admin' => $this->view['admin'],
            'customer' => $this->view['customer'],
            'vehicle' => $this->view['vehicle'],
        ];
    }

    protected function setCustomAddColumns(): void
    {
        $this->customAddColumns = [
            'action' => $this->view['action'],
        ];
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
            'vehicle' => function ($query, $keyword) {
                $query->whereHas('vehicle', function ($subQuery) use ($keyword) {
                    $subQuery->where('name', 'like', '%' . $keyword . '%');
                });
            },
        ];
    }

    protected function setCustomRawColumns(): void
    {
        $this->customRawColumns = ['action', 'type', 'status', 'admin', 'customer', 'vehicle'];
    }
}
