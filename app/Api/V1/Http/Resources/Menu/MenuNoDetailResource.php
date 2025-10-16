<?php

namespace App\Api\V1\Http\Resources\Menu;

use Illuminate\Http\Resources\Json\JsonResource;

class MenuNoDetailResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'position' => $this->position,
        ];
    }
}
