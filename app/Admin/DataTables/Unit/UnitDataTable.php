<?php

namespace App\Admin\DataTables\Unit;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Unit\UnitRepositoryInterface;


class UnitDataTable extends BaseDataTable
{
    protected $nameTable = 'unitTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        UnitRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }


    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.unit.datatable.action',
            'name' => 'admin.unit.datatable.name',
            'symbol' => 'admin.unit.datatable.symbol',
            'description' => 'admin.unit.datatable.description',
        ];
    }

    public function setColumnSearch(): void
    {

        $this->columnAllSearch = [0, 1, 2];

        $this->columnSearchSelect = [];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], []);

        return $query;
    }


    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.unit');
    }


    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'name' => $this->view['name'],
            'symbol' => $this->view['symbol'],
            'description' => $this->view['description'],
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
        $this->customRawColumns = ['name', 'symbol', 'description', 'action'];
    }

    public function setCustomFilterColumns(): void {}
}
