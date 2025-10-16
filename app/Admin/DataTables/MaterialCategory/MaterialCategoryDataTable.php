<?php

namespace App\Admin\DataTables\MaterialCategory;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\MaterialCategory\MaterialCategoryRepositoryInterface;


class MaterialCategoryDataTable extends BaseDataTable
{
    protected $nameTable = 'materialCategoryTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        MaterialCategoryRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }


    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.material_category.datatable.action',
            'name' => 'admin.material_category.datatable.name',
            'description' => 'admin.material_category.datatable.description',
        ];
    }

    public function setColumnSearch(): void
    {

        $this->columnAllSearch = [0, 1];

        $this->columnSearchSelect = [];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], []);

        return $query;
    }


    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.material_category');
    }


    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'name' => $this->view['name'],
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
        $this->customRawColumns = ['name', 'description', 'action'];
    }

    public function setCustomFilterColumns(): void {}
}
