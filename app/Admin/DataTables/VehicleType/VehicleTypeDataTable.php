<?php

namespace App\Admin\DataTables\VehicleType;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use App\Enums\Vehicle\FuelType;
use App\Enums\Vehicle\Transmission;

class VehicleTypeDataTable extends BaseDataTable
{
    protected $nameTable = 'vehicleTypeTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        VehicleTypeRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }


    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.vehicle_type.datatable.action',
            'name' => 'admin.vehicle_type.datatable.name',
            'fuel_type' => 'admin.vehicle_type.datatable.fuel_type',
            'transmission' => 'admin.vehicle_type.datatable.transmission',
        ];
    }

    public function setColumnSearch(): void
    {
        $this->columnAllSearch = [0, 1, 2];

        $this->columnSearchSelect = [
            [
                'column' => 1,
                'data' => FuelType::asSelectArray(),
            ],
            [
                'column' => 2,
                'data' => Transmission::asSelectArray(),
            ]
        ];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], []);

        return $query;
    }


    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.vehicle_type');
    }


    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'name' => $this->view['name'],
            'fuel_type' => $this->view['fuel_type'],
            'transmission' => $this->view['transmission'],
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
        $this->customRawColumns = ['name', 'fuel_type', 'transmission', 'action'];
    }

    public function setCustomFilterColumns(): void {}
}
