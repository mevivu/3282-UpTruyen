<?php

namespace App\Admin\Http\Controllers\Department;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Department\DepartmentRequest;
use App\Admin\Repositories\Department\DepartmentRepositoryInterface;
use App\Admin\Services\Department\DepartmentServiceInterface;
use App\Admin\DataTables\Department\DepartmentDataTable;
use App\Admin\DataTables\Employee\EmployeeDataTable;

class DepartmentController extends Controller
{
    public function __construct(
        DepartmentRepositoryInterface $repository,
        DepartmentServiceInterface $service
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.department.index',
            'indexEmployee' => 'admin.employee.index',
            'show' => 'admin.department.show'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.department.index',
            'show' => 'admin.department.show',
        ];
    }
    public function index(DepartmentDataTable $dataTable)
    {

        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('Danh sách phòng ban'))
        ]);
    }

    public function show($id, EmployeeDataTable $dataTable)
    {
        $department = $this->repository->findOrFail($id);
        return $dataTable->with('department_id', $id)->render($this->view['indexEmployee'], [
            'breadcrumbs' => $this->crums->add(__('Danh sách phòng ban'), route($this->route['index']))->add(__('Danh sách nhân viên')),
            'list' => __('Danh sách nhân viên của ' . $department->name),
        ]);
    }
}
