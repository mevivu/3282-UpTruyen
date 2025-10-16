<?php

namespace App\Admin\Http\Controllers\EmployeeEvaluationCriteria;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaRequest;
use App\Admin\Repositories\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaRepositoryInterface;
use App\Admin\Services\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaServiceInterface;
use App\Admin\DataTables\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaDataTable;

class EmployeeEvaluationCriteriaController extends Controller
{
    public function __construct(
        EmployeeEvaluationCriteriaRepositoryInterface $repository,
        EmployeeEvaluationCriteriaServiceInterface $service
    ) {
        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.employee_evaluation_criteria.index',
            'create' => 'admin.employee_evaluation_criteria.create',
            'edit' => 'admin.employee_evaluation_criteria.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.employee_evaluation_criteria.index',
            'create' => 'admin.employee_evaluation_criteria.create',
            'edit' => 'admin.employee_evaluation_criteria.edit',
            'delete' => 'admin.employee_evaluation_criteria.delete'
        ];
    }

    public function index(EmployeeEvaluationCriteriaDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('employee_evaluation_criteria_list')),
            'list' => __('employee_evaluation_criteria_list')
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('employee_evaluation_criteria_list'), route($this->route['index']))->add(__('add')),
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('employee_evaluation_criteria_list'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
            ]
        );
    }

    public function store(EmployeeEvaluationCriteriaRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request->validated());
        }, $this->route['edit']);
    }

    public function update(EmployeeEvaluationCriteriaRequest $request)
    {
        return $this->handleUpdateResponse($request, function ($request) {
            return $this->service->update($request->route('id'), $request->validated());
        });
    }

    public function delete($id)
    {
        return $this->handleDeleteResponse($id, function ($id) {
            return $this->service->delete($id);
        }, $this->route['index']);
    }
}
