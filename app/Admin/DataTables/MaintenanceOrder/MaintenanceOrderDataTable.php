<?php

namespace App\Admin\DataTables\MaintenanceOrder;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\MaintenanceOrder\MaintenanceOrderRepositoryInterface;
use App\Enums\MaintenanceOrder\MaintenanceOrderPaymentMethod;

class MaintenanceOrderDataTable extends BaseDataTable
{
    protected $nameTable = 'maintenanceOrderTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        MaintenanceOrderRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.maintenance_order.datatable.action',
            'is_accounting_done' => 'admin.maintenance_order.datatable.is_accounting_done',
            'is_production_done' => 'admin.maintenance_order.datatable.is_production_done',
            'payment_method' => 'admin.maintenance_order.datatable.payment_method',
        ];
    }

    public function setColumnSearch(): void
    {
        $this->columnAllSearch = [0, 1, 2, 3, 4, 5, 6, 7];
        $this->columnSearchSelect = [
            [
                'column' => 4,
                'data' => MaintenanceOrderPaymentMethod::asSelectArray(),
            ],
            [
                'column' => 5,
                'data' => [0 => 'Chưa xử lý', 1 => 'Đã xử lý'],
            ],
            [
                'column' => 6,
                'data' => [0 => 'Chưa xử lý', 1 => 'Đã xử lý'],
            ]
        ];
        $this->columnSearchDate = [7];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], ['accountant', 'production', 'customer', 'vehicle']);

        return $query;
    }

    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.maintenance_order');
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'created_at' => '{{ format_date($created_at, "d-m-Y") }}',
            'total_amount' => '{{ format_price($total_amount) }}',
            'total_material_amount' => '{{ format_price($total_material_amount) }}',
            'total_labor_amount' => '{{ format_price($total_labor_amount) }}',
            'is_accounting_done' => $this->view['is_accounting_done'],
            'is_production_done' => $this->view['is_production_done'],
            'payment_method' => $this->view['payment_method'],
        ];
    }

    protected function setCustomAddColumns(): void
    {
        $this->customAddColumns = [
            'action' => $this->view['action'],
        ];
    }

    public function setCustomFilterColumns(): void
    {
        $this->customFilterColumns = [];
    }

    protected function setCustomRawColumns(): void
    {
        $this->customRawColumns = ['action', 'is_accounting_done', 'is_production_done', 'payment_method'];
    }
}
