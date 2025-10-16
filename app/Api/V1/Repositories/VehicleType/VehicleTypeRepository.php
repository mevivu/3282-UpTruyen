<?php

namespace App\Api\V1\Repositories\VehicleType;

use App\Admin\Repositories\VehicleType\VehicleTypeRepository as AdminVehicleTypeRepository;
use App\Api\V1\Repositories\VehicleType\VehicleTypeRepositoryInterface;

class VehicleTypeRepository extends AdminVehicleTypeRepository implements VehicleTypeRepositoryInterface
{
    public function getWithVehicles($id)
    {
        $this->instance = $this->model->with(['vehicles' => function ($query) {
            $query->with(['brand', 'customer']);
        }])->findOrFail($id);

        return $this->instance;
    }

    public function getAllWithVehicles()
    {
        $this->instance = $this->model->with(['vehicles' => function ($query) {
            $query->with(['brand', 'customer']);
        }])->get();

        return $this->instance;
    }

    public function getFeaturedVehicleTypes()
    {
        $this->instance = $this->model->whereHas('vehicles', function ($query) {
            $query->where('is_featured', 1);
        })->with(['vehicles' => function ($query) {
            $query->where('is_featured', 1)->with(['brand', 'customer']);
        }])->get();

        return $this->instance;
    }
}
