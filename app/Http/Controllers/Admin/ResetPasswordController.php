<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Repositories\Admin\AdminRepositoryInterface;
use App\Admin\Services\Admin\AdminServiceInterface;
use App\Http\Requests\Admin\ResetPasswordRequest;

class ResetPasswordController extends Controller
{
    public function __construct(
        AdminRepositoryInterface $repository,
        AdminServiceInterface $service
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

    public function getRoute()
    {
        return [
            'success' => 'admin.password.reset.success',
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
        $data = $request->validated();

        $instance = $this->repository->getQueryBuilder()->where('token_get_password', $data['token'])->first();

        $password = bcrypt($data['password']);

        $this->repository->update($instance->id, [
            'password' => $password,
            'token_get_password' => null
        ]);

        return redirect()->route('admin.login.index')->with('success', __('Đặt lại mật khẩu thành công'));
    }
}
