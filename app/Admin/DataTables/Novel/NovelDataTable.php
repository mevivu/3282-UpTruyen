<?php

namespace App\Admin\DataTables\Novel;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Novel\NovelRepositoryInterface;
use App\Admin\Traits\GetConfig;

class NovelDataTable extends BaseDataTable
{

    use GetConfig;
    protected $nameTable = 'novelTable';
    protected array $actions = ['reset', 'reload'];

    public function __construct(
        NovelRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.novels.datatable.action',
            'image' => 'admin.novels.datatable.image',
            'editlink' => 'admin.novels.datatable.editlink',
            'is_public' => 'admin.novels.datatable.is_public',
            'is_featured' => 'admin.novels.datatable.is-featured',
            'listChapter' => 'admin.novels.datatable.list_chapter'
        ];
    }

    public function setColumnSearch(): void
    {

        $this->columnAllSearch = [1, 2, 3, 4];

        $this->columnSearchDate = [4];

        $this->columnSearchSelect = [
            [
                'column' => 2,
                'data' => [0 => 'Chưa xuất bản', 1 => 'Đã xuất bản']
            ],
            [
                'column' => 3,
                'data' => [0 => 'Không', 1 => 'Có']
            ],
        ];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], []);

        return $query;
    }


    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.novel', []);
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'image' => $this->view['image'],
            'is_public' => $this->view['is_public'],
            'title' => $this->view['editlink'],
            'is_featured' => $this->view['is_featured'],
            'list_chapter' => $this->view['listChapter'],
            'created_at' => '{{ date("d-m-Y", strtotime($created_at)) }}',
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
        $this->customRawColumns = ['image', 'title', 'is_public', 'is_featured', 'action', 'list_chapter'];
    }
}
