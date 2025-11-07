<?php

namespace App\Admin\DataTables\NovelCategory;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\NovelCategory\NovelCategoryRepositoryInterface;
use App\Models\NovelCategory;


class NovelCategoryDataTable extends BaseDataTable
{
    protected $nameTable = 'novelCategoryTable';

    public function __construct(
        NovelCategoryRepositoryInterface $repository
    ) {
        $this->repository = $repository;

        parent::__construct();
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.novels_categories.datatable.action',
            'name' => 'admin.novels_categories.datatable.editlink',
            'is_public' => 'admin.novels_categories.datatable.is_public',
            'parents_name' => 'admin.novels_categories.datatable.parents',
            'avatar' => 'admin.novels_categories.datatable.image',
        ];
    }

    public function setColumnSearch(): void
    {

        $this->columnAllSearch = [0, 1];

        $this->columnSearchSelect = [
            [
                'column' => 1,
                'data' => [0 => 'Chưa xuất bản', 1 => 'Đã xuất bản']
            ],
        ];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], []);

        if (!auth('admin')->user()->hasRole('superAdmin')) {
            $admin = auth('admin')->user();
            $query->whereHas('business.admins', function ($q) use ($admin) {
                $q->where('admins.id', $admin->id);
            });
        }
        return $query;
    }

    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.novel_category', ['categories']);
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'name' => $this->view['name'],
            'created_at' => '{{ format_date($created_at) }}',
            'is_public' => $this->view['is_public'],
            'parents_name' => function ($novel_category) {
                return view($this->view['parents_name'], [
                    'parents_name' => $novel_category->categories,
                ])->render();
            },
            'avatar' => $this->view['avatar'],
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
        $this->customRawColumns = ['name', 'action', 'is_public', 'parent_name', 'avatar'];
    }
}
