<?php

namespace App\Admin\Services\VehicleType;

use App\Admin\Services\VehicleType\VehicleTypeServiceInterface;
use App\Admin\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use Illuminate\Http\Request;

class VehicleTypeService implements VehicleTypeServiceInterface
{
    protected $data;

    protected $repository;

    public function __construct(VehicleTypeRepositoryInterface $repository)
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
