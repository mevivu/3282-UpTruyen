<?php

namespace App\Admin\DataTables\Material;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Material\MaterialRepositoryInterface;

class MaterialDataTable extends BaseDataTable
{
    protected $nameTable = 'materialTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        MaterialRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.material.datatable.action',
            'name' => 'admin.material.datatable.name',
            'category' => 'admin.material.datatable.category',
            'unit' => 'admin.material.datatable.unit',
            'stock' => 'admin.material.datatable.stock',
            'unit_price' => 'admin.material.datatable.unit_price',
            'import_price' => 'admin.material.datatable.import_price',
            'description' => 'admin.material.datatable.description',
        ];
    }

    public function setColumnSearch(): void
    {
        $this->columnAllSearch = [0, 1, 2, 3, 4, 5];
        $this->columnSearchSelect = [];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], ['category']);
        if ($this->type == 'in_or_out_stock') {
            $query->where(function ($q) {
                $q->whereColumn('stock', '<', 'warning_level')
                    ->orWhere('stock', '<=', 0);
            });
        }

        return $query;
    }

    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.material');
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'name' => $this->view['name'],
            'category' => $this->view['category'],
            'unit' => $this->view['unit'],
            'stock' => $this->view['stock'],
            'unit_price' => $this->view['unit_price'],
            'import_price' => $this->view['import_price'],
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
        $this->customRawColumns = ['name', 'category', 'unit', 'stock', 'unit_price', 'import_price', 'description', 'action'];
    }

    public function setCustomFilterColumns(): void
    {
        $this->customFilterColumns = [
            'category' => function ($query, $keyword) {
                $query->whereHas('category', function ($subQuery) use ($keyword) {
                    $subQuery->where('name', 'like', '%' . $keyword . '%');
                });
            },
        ];
    }
}
