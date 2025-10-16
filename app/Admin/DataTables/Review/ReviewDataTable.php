<?php

namespace App\Admin\DataTables\Review;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Review\ReviewRepositoryInterface;
use App\Enums\Service\ServiceType;
use Illuminate\Database\Eloquent\Builder;

class ReviewDataTable extends BaseDataTable
{
    protected $nameTable = 'reviewTable';

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        ReviewRepositoryInterface $repository
    ) {
        parent::__construct();

        $this->repository = $repository;
    }
    protected function setColumnSearch()
    {
        $this->columnAllSearch = [0, 1, 2, 3, 4];

        $this->columnSearchDate = [4];

        $this->columnSearchSelect = [
            [
                'column' => 1,
                'data' => ServiceType::asSelectArray(),
            ]
        ];
    }

    public function setView(): void
    {
        $this->view = [
            'editlink' => 'admin.reviews.datatable.editlink',
            'customer' => 'admin.reviews.datatable.customer',
            'type' => 'admin.reviews.datatable.type',
            'rating' => 'admin.reviews.datatable.rating',
        ];
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'id' => $this->view['editlink'],
            'customer' => $this->view['customer'],
            'type' => $this->view['type'],
            'rating' => $this->view['rating'],
            'created_at' => '{{ format_datetime($created_at) }}',
        ];
    }

    /**
     * Get query source of dataTable.
     *
     * @return Builder
     */
    public function query(): Builder
    {
        return $this->repository->getByQueryBuilder([], ['customer']);
    }

    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.review', []);
    }

    protected function setCustomAddColumns(): void
    {
        $this->customAddColumns = [];
    }

    protected function setCustomRawColumns(): void
    {
        $this->customRawColumns = ['id', 'customer', 'type', 'rating'];
    }

    public function setCustomFilterColumns(): void
    {
        $this->customFilterColumns = [
            'customer' => function ($query, $keyword) {
                $query->whereHas('customer', function ($subQuery) use ($keyword) {
                    $subQuery->where('customer_firstname', 'like', '%' . $keyword . '%')
                        ->orWhere('customer_lastname', 'like', '%' . $keyword . '%')
                        ->orWhere('customer_phone', 'like', '%' . $keyword . '%')
                        ->orWhere('customer_email', 'like', '%' . $keyword . '%');
                });
            },
        ];
    }
}
