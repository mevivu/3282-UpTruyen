<?php

namespace App\Admin\DataTables\CustomerCategory;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\CustomerCategory\CustomerCategoryRepositoryInterface;


class CustomerCategoryDataTable extends BaseDataTable
{
    protected $nameTable = 'customerCategoryTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        CustomerCategoryRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }


    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.customer_category.datatable.action',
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
        $this->customColumns = config('datatables_columns.customer_category');
    }


    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [];
    }


    protected function setCustomAddColumns(): void
    {
        $this->customAddColumns = [
            'action' => $this->view['action'],
        ];
    }


    protected function setCustomRawColumns(): void
    {
        $this->customRawColumns = ['action'];
    }

    public function setCustomFilterColumns(): void {}
}
