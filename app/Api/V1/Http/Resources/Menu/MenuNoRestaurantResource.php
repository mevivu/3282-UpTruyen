<?php

namespace App\Api\V1\Http\Resources\Menu;

use App\Api\V1\Http\Resources\Food\FoodResource;
use App\Api\V1\Http\Resources\Restaurant\RestaurantBasicResource;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuNoRestaurantResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'position' => $this->position,
            'foods' => FoodResource::collection($this->foods),
            'special_foods' => FoodResource::collection($this->special_foods),
        ];
    }
}
