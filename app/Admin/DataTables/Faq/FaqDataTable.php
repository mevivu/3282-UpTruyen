<?php

namespace App\Admin\DataTables\Faq;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Faq\FaqRepositoryInterface;

class FaqDataTable extends BaseDataTable
{
    protected $nameTable = 'faqTable';
    protected array $actions = ['reset', 'reload'];

    public function __construct(
        FaqRepositoryInterface $repository
    ) {
        parent::__construct();
        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.faq.datatable.action',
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
        $this->customColumns = config('datatables_columns.faq', []);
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
        $this->customRawColumns = ['title', 'content', 'action'];
    }

    public function setCustomFilterColumns(): void {}
}
