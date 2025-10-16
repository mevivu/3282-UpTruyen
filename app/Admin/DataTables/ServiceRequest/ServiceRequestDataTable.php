<?php

namespace App\Admin\DataTables\ServiceRequest;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\ServiceRequest\ServiceRequestRepositoryInterface;
use App\Enums\DefaultStatus;
use App\Enums\Service\ServiceType;

class ServiceRequestDataTable extends BaseDataTable
{
    protected $nameTable = 'serviceRequestTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        ServiceRequestRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.service_request.datatable.action',
            'vehicle' => 'admin.service_request.datatable.vehicle',
            'customer' => 'admin.service_request.datatable.customer',
            'status' => 'admin.service_request.datatable.status',
            'type' => 'admin.service_request.datatable.type',
        ];
    }

    public function setColumnSearch(): void
    {
        $this->columnAllSearch = [0, 1, 2, 3, 4];
        $this->columnSearchSelect = [
            [
                'column' => 2,
                'data' => ServiceType::asSelectArray(),
            ],
            [
                'column' => 3,
                'data' => DefaultStatus::asSelectArray(),
            ],
        ];

        $this->columnSearchDate = [4];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], ['vehicle', 'customer']);
        return $query;
    }

    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.service_request');
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'vehicle' => $this->view['vehicle'],
            'customer' => $this->view['customer'],
            'status' => $this->view['status'],
            'type' => $this->view['type'],
            'created_at' => '{{ format_datetime($created_at) }}',
        ];
    }

    protected function setCustomAddColumns(): void
    {
        $this->customAddColumns = [
            'action' => $this->view['action'],
        ];
    }

    protected function setCustomRawColumns(): void
    {
        $this->customRawColumns = ['vehicle', 'customer', 'status', 'action', 'type'];
    }

    public function setCustomFilterColumns(): void
    {
        $this->customFilterColumns = [
            'customer' => function ($query, $keyword) {
                $query->whereHas('customer', function ($query) use ($keyword) {
                    $query->where('customer_firstname', 'like', '%' . $keyword . '%')
                        ->orWhere('customer_lastname', 'like', '%' . $keyword . '%')
                        ->orWhere('customer_phone', 'like', '%' . $keyword . '%')
                        ->orWhere('customer_email', 'like', '%' . $keyword . '%');
                });
            },
            'vehicle' => function ($query, $keyword) {
                $query->whereHas('vehicle', function ($query) use ($keyword) {
                    $query->whereRaw("name LIKE ?", ["%{$keyword}%"]);
                });
            },
        ];
    }
}
