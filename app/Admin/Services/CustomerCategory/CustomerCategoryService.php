<?php

namespace App\Admin\Services\CustomerCategory;

use App\Admin\Services\CustomerCategory\CustomerCategoryServiceInterface;
use App\Admin\Repositories\CustomerCategory\CustomerCategoryRepositoryInterface;
use Illuminate\Http\Request;

class CustomerCategoryService implements CustomerCategoryServiceInterface
{
    protected $data;

    protected $repository;

    public function __construct(CustomerCategoryRepositoryInterface $repository)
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
