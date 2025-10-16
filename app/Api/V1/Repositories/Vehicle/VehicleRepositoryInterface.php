<?php

namespace App\Api\V1\Repositories\Vehicle;

use App\Admin\Repositories\EloquentRepositoryInterface;
use Illuminate\Http\Request;

interface VehicleRepositoryInterface extends EloquentRepositoryInterface
{
    public function getWithDetails($id);
    public function getMyVehicles(Request $request);
}
