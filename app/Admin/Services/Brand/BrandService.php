<?php

namespace App\Admin\Services\Brand;

use App\Admin\Services\Brand\BrandServiceInterface;
use App\Admin\Repositories\Brand\BrandRepositoryInterface;
use Illuminate\Http\Request;

class BrandService implements BrandServiceInterface
{
    protected $data;

    protected $repository;

    public function __construct(BrandRepositoryInterface $repository)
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
