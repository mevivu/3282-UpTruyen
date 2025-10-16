<?php

namespace App\Admin\Services\MaterialCategory;

use App\Admin\Services\MaterialCategory\MaterialCategoryServiceInterface;
use App\Admin\Repositories\MaterialCategory\MaterialCategoryRepositoryInterface;
use Illuminate\Http\Request;

class MaterialCategoryService implements MaterialCategoryServiceInterface
{
    protected $data;

    protected $repository;

    public function __construct(MaterialCategoryRepositoryInterface $repository)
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
