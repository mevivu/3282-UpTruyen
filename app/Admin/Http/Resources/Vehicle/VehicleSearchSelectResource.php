<?php

namespace App\Admin\Http\Resources\Vehicle;

use Illuminate\Http\Resources\Json\JsonResource;

class VehicleSearchSelectResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'text' => 'Xe: ' . $this->name,
        ];
    }
}
