<?php

namespace App\Services\Customer;

use App\Services\Customer\CustomerServiceInterface;
use  App\Repositories\Customer\CustomerRepositoryInterface;
use Illuminate\Http\Request;
use App\Admin\Traits\Setup;

class CustomerService implements CustomerServiceInterface
{
    use Setup;

    protected $data;

    protected $repository;

    public function __construct(CustomerRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function updatePassword(Request $request)
    {

        $this->data = $request->validated();

        $instance = $this->repository->findBy([
            'code' => $this->data['code'],
            'token_get_password' => $this->data['token']
        ]);

        $password = bcrypt($this->data['password']);

        return $this->repository->updateObject($instance, [
            'password' => $password,
            'token_get_password' => $this->generateTokenGetPassword()
        ]);
    }
}
