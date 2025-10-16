<?php

namespace App\Http\Controllers\Customer;

use App\Admin\Http\Controllers\Controller;
use App\Http\Requests\Customer\ResetPasswordRequest;
use App\Repositories\Customer\CustomerRepositoryInterface;
use App\Services\Customer\CustomerServiceInterface;

class ResetPasswordController extends Controller
{
    //
    public function __construct(
        CustomerRepositoryInterface $repository,
        CustomerServiceInterface $service
    )
    {
        parent::__construct();
        $this->repository = $repository;
        $this->service = $service;
    }
    public function getView()
    {
        return [
            'edit' => 'customer.password.reset.edit',
            'success' => 'customer.password.reset.success',
        ];
    }

    public function getroute()
    {
        return [
            'success' => 'customer.password.reset.success',
        ];
    }
    public function success(){
        return view($this->view['success']);
    }
    public function edit(ResetPasswordRequest $request){
        $data = $request->validated();

        return view($this->view['edit'], $data);
    }

    public function update(ResetPasswordRequest $request){
        $this->service->updatePassword($request);
        return redirect()->route($this->route['success']);
    }
}
