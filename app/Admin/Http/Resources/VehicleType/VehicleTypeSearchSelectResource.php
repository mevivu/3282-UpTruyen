<?php

namespace App\Admin\Http\Resources\VehicleType;

use Illuminate\Http\Resources\Json\JsonResource;

class VehicleTypeSearchSelectResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'text' => 'Loại phương tiện: ' . $this->name,
        ];
    }
}
