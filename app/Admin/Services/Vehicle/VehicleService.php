<?php

namespace App\Admin\Services\Vehicle;

use App\Admin\Services\Vehicle\VehicleServiceInterface;
use App\Admin\Repositories\Vehicle\VehicleRepositoryInterface;
use Illuminate\Http\Request;

class VehicleService implements VehicleServiceInterface
{
    protected $data;

    protected $repository;

    public function __construct(VehicleRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();

        if (isset($this->data['gallery'])) {
            $this->data['gallery'] = explode(',', $this->data['gallery']);
        }

        $instance = $this->repository->create($this->data);
        return $instance;
    }

    public function update(Request $request)
    {
        $this->data = $request->validated();
        if (isset($this->data['gallery'])) {
            $this->data['gallery'] = explode(',', $this->data['gallery']);
        }

        if (isset($this->data['warranty_information'])) {
            $this->data['warranty_information'] = json_encode($this->data['warranty_information']);
        }

        $instance = $this->repository->update($this->data['id'], $this->data);
        return $instance;
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}
