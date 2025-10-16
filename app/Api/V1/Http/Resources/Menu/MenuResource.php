<?php

namespace App\Api\V1\Http\Resources\Menu;

use App\Api\V1\Http\Resources\Food\FoodResource;
use App\Api\V1\Http\Resources\Restaurant\RestaurantBasicResource;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'position' => $this->position,
            'restaurants' => new RestaurantBasicResource($this->restaurant),
            'foods' => FoodResource::collection($this->foods),
        ];
    }
}
