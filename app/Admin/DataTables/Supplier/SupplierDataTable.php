<?php

namespace App\Admin\DataTables\Supplier;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Supplier\SupplierRepositoryInterface;


class SupplierDataTable extends BaseDataTable
{
    protected $nameTable = 'supplierTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        SupplierRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }


    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.supplier.datatable.action',
            'name' => 'admin.supplier.datatable.name',
            'phone' => 'admin.supplier.datatable.phone',
            'address' => 'admin.supplier.datatable.address',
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
        $this->customColumns = config('datatables_columns.supplier');
    }


    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'name' => $this->view['name'],
            'phone' => $this->view['phone'],
            'address' => $this->view['address'],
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
        $this->customRawColumns = ['name', 'phone', 'address', 'action'];
    }

    public function setCustomFilterColumns(): void {}
}
