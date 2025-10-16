<?php

namespace App\Api\V1\Repositories\Service;

use App\Admin\Repositories\Service\ServiceRepository as AdminServiceRepository;
use App\Api\V1\Repositories\Service\ServiceRepositoryInterface;
use Illuminate\Http\Request;

class ServiceRepository extends AdminServiceRepository implements ServiceRepositoryInterface
{
    public function getServices(Request $request)
    {
        return $this->model
            ->when($request->input('service_type'), function ($query, $serviceType) {
                $query->where('type', $serviceType);
            })
            ->when($request->input('vehicle_type_id'), function ($query, $vehicleTypeId) {
                $query->where('vehicle_type_id', $vehicleTypeId);
            })->get();
    }
}
