<?php

namespace App\Services\Employee;

use App\Services\Employee\EmployeeServiceInterface;
use App\Repositories\Employee\EmployeeRepositoryInterface;
use Illuminate\Http\Request;
use App\Admin\Traits\Setup;

class EmployeeService implements EmployeeServiceInterface
{
    use Setup;

    protected $data;

    protected $repository;

    public function __construct(EmployeeRepositoryInterface $repository)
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
