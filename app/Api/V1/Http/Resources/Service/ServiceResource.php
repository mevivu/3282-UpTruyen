<?php

namespace App\Api\V1\Http\Resources\Service;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'from_price' => $this->from_price,
            'to_price' => $this->to_price,
        ];
    }
}
