<?php

namespace App\Admin\Services\Supplier;

use App\Admin\Services\Supplier\SupplierServiceInterface;
use App\Admin\Repositories\Supplier\SupplierRepositoryInterface;
use Illuminate\Http\Request;

class SupplierService implements SupplierServiceInterface
{
    protected $data;

    protected $repository;

    public function __construct(SupplierRepositoryInterface $repository)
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
