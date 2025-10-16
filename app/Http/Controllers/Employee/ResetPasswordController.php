<?php

namespace App\Http\Controllers\Employee;

use App\Admin\Http\Controllers\Controller;
use App\Http\Requests\Employee\ResetPasswordRequest;
use App\Repositories\Employee\EmployeeRepositoryInterface;
use App\Services\Employee\EmployeeServiceInterface;

class ResetPasswordController extends Controller
{
    public function __construct(
        EmployeeRepositoryInterface $repository,
        EmployeeServiceInterface $service
    ) {
        parent::__construct();
        $this->repository = $repository;
        $this->service = $service;
    }
    public function getView()
    {
        return [
            'edit' => 'employee.password.reset.edit',
            'success' => 'employee.password.reset.success',
        ];
    }

    public function getroute()
    {
        return [
            'success' => 'employee.password.reset.success',
        ];
    }
    public function success()
    {
        return view($this->view['success']);
    }
    public function edit(ResetPasswordRequest $request)
    {
        $data = $request->validated();

        return view($this->view['edit'], $data);
    }

    public function update(ResetPasswordRequest $request)
    {
        $this->service->updatePassword($request);
        return redirect()->route($this->route['success']);
    }
}
