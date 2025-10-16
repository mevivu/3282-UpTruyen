<?php

namespace App\Api\V1\Http\Resources\Vehicle;

use App\Enums\Vehicle\FuelType;
use App\Enums\Vehicle\Transmission;
use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'license_plate' => $this->license_plate,
            'vin' => $this->vin,
            'name' => $this->name,
            'avatar' => $this->avatar ? asset($this->avatar) : null,
            'gallery' => $this->gallery ? array_map(function ($image) {
                return asset($image);
            }, $this->gallery->toArray()) : [],
            'brand' => $this->brand->name,
            'vehicle_type' => [
                'id' => $this->vehicle_type->id ?? null,
                'name' => $this->vehicle_type->name ?? null,
                'description' => $this->vehicle_type->description ?? null,
                'fuel_type' => $this->vehicle_type->fuel_type ? FuelType::getDescription($this->vehicle_type->fuel_type) : null,
                'transmission' => $this->vehicle_type->transmission ? Transmission::getDescription($this->vehicle_type->transmission) : null,
                'seats' => $this->vehicle_type->seats ?? null,
            ],
            'color' => $this->color,
            'manufacture_year' => $this->manufacture_year,
            'price' => $this->price,
            'description' => $this->description,
            'specifications' => $this->specifications,
            'warranty_information' => $this->warranty_information ? json_decode($this->warranty_information) : null,
            'vehicle_boxes' => $this->vehicle_boxes->where('is_active', 1)->map(function ($box) {
                return [
                    'id' => $box->id,
                    'name' => $box->name,
                    'description' => $box->description,
                    'price' => $box->price,
                ];
            })->values()->toArray()
        ];
    }
}
