<?php

namespace App\Admin\DataTables\NovelChapter;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\NovelChapter\NovelChapterRepositoryInterface;
use App\Admin\Traits\GetConfig;

class NovelChapterDataTable extends BaseDataTable
{

    use GetConfig;
    protected $nameTable = 'novelTable';
    protected array $actions = ['reset', 'reload'];

    public function __construct(
        NovelChapterRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.novels_chapters.datatable.action',
            'image' => 'admin.novels_chapters.datatable.image',
            'editlink' => 'admin.novels_chapters.datatable.editlink',
            'is_public' => 'admin.novels_chapters.datatable.is_public',
            'is_featured' => 'admin.novels_chapters.datatable.is-featured'
        ];
    }

    public function setColumnSearch(): void
    {

        $this->columnAllSearch = [1, 2, 3];

        $this->columnSearchDate = [3];

        $this->columnSearchSelect = [
            [
                'column' => 1,
                'data' => [0 => 'Chưa xuất bản', 1 => 'Đã xuất bản']
            ],
            [
                'column' => 2,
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
        $this->customColumns = config('datatables_columns.novel_chapter', []);
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            // 'image' => $this->view['image'],
            'is_public' => $this->view['is_public'],
            'title' => $this->view['editlink'],
            'is_featured' => $this->view['is_featured'],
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
        $this->customRawColumns = ['title', 'is_public', 'is_featured', 'action'];
    }
}
