<?php

namespace App\Admin\DataTables\MaterialTransaction;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\MaterialTransaction\MaterialTransactionRepositoryInterface;
use App\Enums\DefaultStatus;
use App\Enums\Material\MaterialTransactionType;

class MaterialExportTransactionDataTable extends BaseDataTable
{
    protected $nameTable = 'materialTransactionTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        MaterialTransactionRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }


    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.material_transaction.datatable.action',
            'status' => 'admin.material_transaction.datatable.status',
        ];
    }

    public function setColumnSearch(): void
    {

        $this->columnAllSearch = [0, 1, 2];

        $this->columnSearchSelect = [
            [
                'column' => 1,
                'data' => DefaultStatus::asSelectArray(),
            ]
        ];

        $this->columnSearchDate = [2];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], [])->where('type', MaterialTransactionType::Export->value);
        if (isEmployee()) {
            if (hasRole('procurementStaff')) {
                $query->where('created_by', auth('admin')->id());
            }
            if (hasRole('warehouseStaff')) {
                $query->where(function ($q) {
                    $q->where('approved_by', auth('admin')->id())
                        ->orWhereNull('approved_by');
                });
            }
        }
        return $query;
    }


    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.material_transaction');
    }


    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'created_at' => '{{ format_date($created_at, "d-m-Y") }}',
            'status' => $this->view['status'],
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
        $this->customRawColumns = ['action', 'status'];
    }

    public function setCustomFilterColumns(): void {}
}
