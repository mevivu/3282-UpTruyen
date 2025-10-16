<?php

namespace App\Admin\DataTables\Vehicle;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Vehicle\VehicleRepositoryInterface;
use Log;

class VehicleDataTable extends BaseDataTable
{
    protected $nameTable = 'vehicleTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        VehicleRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }


    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.vehicle.datatable.action',
            'general_information' => 'admin.vehicle.datatable.general_information',
            'basic_technical_specifications' => 'admin.vehicle.datatable.basic_technical_specifications',
            'name' => 'admin.vehicle.datatable.name',
            'gallery' => 'admin.vehicle.datatable.gallery',
        ];
    }

    public function setColumnSearch(): void
    {

        $this->columnAllSearch = [0, 1, 4];

        $this->columnSearchSelect = [];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], [])->with(['vehicle_type', 'brand']);
        return $query;
    }


    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.vehicle');
    }


    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'name' => $this->view['name'],
            'gallery' => $this->view['gallery'],
            'general_information' => $this->view['general_information'],
            'basic_technical_specifications' => $this->view['basic_technical_specifications'],
            'price' => '{{ format_price($price) }}',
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
        $this->customRawColumns = ['gallery', 'name', 'general_information', 'basic_technical_specifications', 'action'];
    }

    public function setCustomFilterColumns(): void {}
}
