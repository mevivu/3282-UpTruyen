<?php

namespace App\Admin\DataTables\EmployeeEvaluationCriteria;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaRepositoryInterface;

class EmployeeEvaluationCriteriaDataTable extends BaseDataTable
{
    protected $nameTable = 'employeeEvaluationCriteriaTable';
    protected array $actions = ['reset', 'reload'];

    public function __construct(
        EmployeeEvaluationCriteriaRepositoryInterface $repository
    ) {
        parent::__construct();
        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.employee_evaluation_criteria.datatable.action',
        ];
    }

    public function setColumnSearch(): void
    {
        $this->columnAllSearch = [0, 1];
        $this->columnSearchSelect = [];
    }

    public function query()
    {
        return $this->repository->getByQueryBuilder([], []);
    }

    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.employee_evaluation_criteria', []);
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
