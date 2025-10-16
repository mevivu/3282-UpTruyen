<?php

namespace App\Admin\Services\Department;

use App\Admin\Services\Department\DepartmentServiceInterface;
use App\Admin\Repositories\Department\DepartmentRepositoryInterface;
use Illuminate\Http\Request;

class DepartmentService implements DepartmentServiceInterface
{
    protected $data;

    protected $repository;

    public function __construct(DepartmentRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();
        $instance = $this->repository->create($this->data);
        return $instance;
    }

    public function update(Request $request)
    {
        $this->data = $request->validated();
        $instance = $this->repository->update($this->data['id'], $this->data);
        return $instance;
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}
