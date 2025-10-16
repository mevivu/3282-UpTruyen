<?php

namespace App\Api\V1\Http\Resources\VehicleType;

use Illuminate\Http\Resources\Json\JsonResource;

class VehicleTypeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'avatar' => asset($this->avatar),
            'vehicles' => $this->vehicles->whereNull('customer_id')->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'avatar' => asset($item->avatar),
                    'type' => $item->vehicle_type->name,
                    'vin' => $item->vin,
                ];
            })->values()->toArray()
        ];
    }
}
