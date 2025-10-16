<?php

namespace App\Admin\DataTables\AssignmentHistory;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\AssignmentHistory\AssignmentHistoryRepositoryInterface;

class AssignmentHistoryDataTable extends BaseDataTable
{
    protected $nameTable = 'assignmentHistoryTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        AssignmentHistoryRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'admin' => 'admin.order.datatable.admin',
            'customer' => 'admin.order.datatable.customer',
        ];
    }

    public function setColumnSearch(): void
    {
        $this->columnAllSearch = [0, 1, 2, 3];
        $this->columnSearchSelect = [];
        $this->columnSearchDate = [3];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], ['admin', 'customer']);
        return $query;
    }

    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.assignment_history', []);
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'admin' => $this->view['admin'],
            'customer' => $this->view['customer'],
            'created_at' => '{{ format_date($created_at, "d-m-Y H:i") }}',
        ];
    }

    protected function setCustomAddColumns(): void
    {
        $this->customAddColumns = [];
    }

    protected function setCustomRawColumns(): void
    {
        $this->customRawColumns = ['admin', 'customer'];
    }

    public function setCustomFilterColumns(): void
    {
        $this->customFilterColumns = [];
    }
}
