<?php

namespace App\Admin\Repositories\VehicleBox;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface VehicleBoxRepositoryInterface extends EloquentRepositoryInterface
{
    public function getQueryBuilderByVehicle($vehicleId);
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
}
