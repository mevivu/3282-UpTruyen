<?php

namespace App\Admin\Services\Employee;

use App\Admin\Services\Employee\EmployeeServiceInterface;
use App\Admin\Repositories\Employee\EmployeeRepositoryInterface;
use App\Admin\Traits\Roles;
use Illuminate\Http\Request;

class EmployeeService implements EmployeeServiceInterface
{
    use Roles;
    protected $data;

    protected $repository;

    public function __construct(
        EmployeeRepositoryInterface $repository,
    ) {
        $this->repository = $repository;
    }

    public function store(Request $request)
    {

        $this->data = $request->validated();

        $this->data['password'] = bcrypt($this->data['password']);

        $instance = $this->repository->create($this->data);
        $instance->syncRoles($request->roles);

        return $instance;
    }

    public function update(Request $request)
    {
        $this->data = $request->safe()->except(['old_password']);

        if (isset($this->data['password']) && $this->data['password']) {
            $this->data['password'] = bcrypt($this->data['password']);
        } else {
            unset($this->data['password']);
        }



        $admin = $this->repository->update($this->data['id'], $this->data);
        $admin->syncRoles($request->roles);

        return $admin;
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}
