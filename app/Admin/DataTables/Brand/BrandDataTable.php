<?php

namespace App\Admin\DataTables\Brand;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Brand\BrandRepositoryInterface;


class BrandDataTable extends BaseDataTable
{
    protected $nameTable = 'brandTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        BrandRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }


    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.brand.datatable.action',
            'country' => 'admin.brand.datatable.country',
            'name' => 'admin.brand.datatable.name',
            'logo' => 'admin.brand.datatable.logo',
        ];
    }

    public function setColumnSearch(): void
    {

        $this->columnAllSearch = [0];

        $this->columnSearchSelect = [];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], []);

        return $query;
    }


    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.brand');
    }


    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'name' => $this->view['name'],
            'logo' => $this->view['logo'],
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
        $this->customRawColumns = ['name', 'logo', 'country','action'];
    }

    public function setCustomFilterColumns(): void {}
}
