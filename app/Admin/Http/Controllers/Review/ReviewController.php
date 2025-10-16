<?php

namespace App\Admin\Http\Controllers\Review;

use App\Admin\DataTables\Review\ReviewDataTable;
use App\Admin\Http\Controllers\Controller;
use App\Admin\Repositories\Review\ReviewRepositoryInterface;

class ReviewController extends Controller
{
    public function __construct(
        ReviewRepositoryInterface $repository,
    ) {
        parent::__construct();
        $this->repository = $repository;
    }
    public function getView(): array
    {
        return [
            'index' => 'admin.reviews.index',
        ];
    }

    public function getRoute(): array
    {
        return [
            'index' => 'admin.review.index',
        ];
    }

    public function index(ReviewDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('review_list')),
            'list' => __('review_list'),
        ]);
    }
}
