<?php

namespace App\Api\V1\Repositories\VehicleType;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface VehicleTypeRepositoryInterface extends EloquentRepositoryInterface
{
    public function getWithVehicles($id);
    public function getAllWithVehicles();
    public function getFeaturedVehicleTypes();
}
