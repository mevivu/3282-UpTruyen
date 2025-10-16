<?php

namespace App\Admin\DataTables\CustomerTransaction;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\CustomerTransaction\CustomerTransactionRepositoryInterface;

class CustomerTransactionDataTable extends BaseDataTable
{
    protected $nameTable = 'customerTransactionTable';
    protected array $actions = ['reset', 'reload'];

    public function __construct(
        CustomerTransactionRepositoryInterface $repository
    ) {
        parent::__construct();
        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.customer_transaction.datatable.action',
        ];
    }

    public function setColumnSearch(): void
    {
        $this->columnAllSearch = [0];
        $this->columnSearchSelect = [];
    }

    public function query()
    {
        return $this->repository->getByQueryBuilder([]);
    }

    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.customer_transactions', []);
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
}
