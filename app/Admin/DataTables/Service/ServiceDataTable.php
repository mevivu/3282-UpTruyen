<?php

namespace App\Admin\DataTables\Service;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Service\ServiceRepositoryInterface;
use App\Enums\Service\ServiceType;

class ServiceDataTable extends BaseDataTable
{
    protected $nameTable = 'serviceTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        ServiceRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.service.datatable.action',
            'name' => 'admin.service.datatable.name',
            'type' => 'admin.service.datatable.type',
            'vehicle_type' => 'admin.service.datatable.vehicle_type',
        ];
    }

    public function setColumnSearch(): void
    {
        $this->columnAllSearch = [0, 1, 2];
        $this->columnSearchSelect = [
            [
                'column' => 1,
                'data' => ServiceType::asSelectArray(),
            ]
        ];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], ['vehicle_type']);
        return $query;
    }

    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.service');
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'name' => $this->view['name'],
            'type' => $this->view['type'],
            'vehicle_type' => $this->view['vehicle_type'],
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
        $this->customRawColumns = ['name', 'type', 'vehicle_type', 'action'];
    }

    public function setCustomFilterColumns(): void
    {
        $this->customFilterColumns = [
            'vehicle_type' => function ($query, $keyword) {
                $query->whereHas('vehicle_type', function ($query) use ($keyword) {
                    $query->where('name', 'like', '%' . $keyword . '%');
                });
            },
        ];
    }
}
