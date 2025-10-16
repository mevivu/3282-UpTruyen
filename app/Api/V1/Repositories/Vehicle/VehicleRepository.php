<?php

namespace App\Api\V1\Repositories\Vehicle;

use App\Admin\Repositories\Vehicle\VehicleRepository as AdminVehicleRepository;
use App\Api\V1\Repositories\Vehicle\VehicleRepositoryInterface;
use Illuminate\Http\Request;

class VehicleRepository extends AdminVehicleRepository implements VehicleRepositoryInterface
{
    public function getWithDetails($id)
    {
        $this->instance = $this->model->with([
            'brand',
            'vehicle_type',
            'customer',
            'vehicle_boxes'
        ])->findOrFail($id);

        return $this->instance;
    }

    public function getMyVehicles(Request $request)
    {
        $vehicleTypeName = $request->input('name', '');
        $this->instance = $this->model->where('customer_id', auth('customer')->user()->id)
            ->where(function ($query) use ($vehicleTypeName) {
                if (!empty($vehicleTypeName)) {
                    $query->whereHas('vehicle_type', function ($q) use ($vehicleTypeName) {
                        $q->where('name', 'like', "%{$vehicleTypeName}%");
                    })->orWhere('name', 'like', "%{$vehicleTypeName}%");
                }
            })
            ->with(['brand', 'vehicle_type', 'customer', 'vehicle_boxes'])
            ->get();

        return $this->instance;
    }
}
