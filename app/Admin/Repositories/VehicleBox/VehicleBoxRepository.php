<?php

namespace App\Admin\Repositories\VehicleBox;

use App\Admin\Repositories\EloquentRepository;
use App\Models\VehicleBox;

class VehicleBoxRepository extends EloquentRepository implements VehicleBoxRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return VehicleBox::class;
    }

    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC')
    {
        $this->getQueryBuilder();
        $this->instance = $this->instance->orderBy($column, $sort);
        return $this->instance;
    }

    public function getQueryBuilderByVehicle($vehicleId)
    {
        $this->getQueryBuilderOrderBy('id', 'DESC');
        $this->instance = $this->instance->where('vehicle_id', $vehicleId);
        return $this->instance;
    }
}
