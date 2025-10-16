<?php

namespace App\Api\V1\Http\Resources\ServiceRequest;

use App\Api\V1\Http\Resources\Service\ServiceResource;
use App\Enums\DefaultStatus;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceRequestResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'note' => $this->note,
            'images' => $this->images ? array_map(function ($image) {
                return asset($image);
            }, $this->images->toArray()) : [],
            'status' => $this->status,
            'type' => $this->type,
            'vehicle_condition_note' => $this->vehicle_condition_note,
            'date' => $this->date,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'vehicle' => [
                'id' => $this->vehicle->id ?? null,
                'license_plate' => $this->vehicle->license_plate ?? null,
                'name' => $this->vehicle->name ?? null,
                'avatar' => $this->vehicle->avatar ? asset($this->vehicle->avatar) : null,
                'type' => $this->vehicle->vehicle_type->name,
                'brand' => $this->vehicle->brand->name,
            ] ?? null,
            'services' => $this->services() ? ServiceResource::collection($this->services()->get()) : [],
        ];
    }
}
