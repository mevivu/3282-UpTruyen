<?php

namespace App\Admin\Http\Controllers\AssignmentHistory;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Repositories\AssignmentHistory\AssignmentHistoryRepositoryInterface;
use App\Admin\Services\AssignmentHistory\AssignmentHistoryServiceInterface;
use App\Admin\DataTables\AssignmentHistory\AssignmentHistoryDataTable;

class AssignmentHistoryController extends Controller
{
    public function __construct(
        AssignmentHistoryRepositoryInterface $repository,
        AssignmentHistoryServiceInterface $service
    ) {
        parent::__construct();
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.assignment_history.index',
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.assignment_history.index',
        ];
    }

    public function index(AssignmentHistoryDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('assignment_history_list')),
            'list' => __('assignment_history_list'),
        ]);
    }
}
