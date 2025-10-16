<?php

namespace App\Api\V1\Http\Resources\Slider;

use Illuminate\Http\Resources\Json\JsonResource;

class SliderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'name' => $this->name,
            'desc' => $this->desc,
            'items' => $this->items->map(function ($item) {
                return [
                    'title' => $item->title,
                    'link' => $item->link,
                    'image' => asset($item->image),
                    'mobile_image' => asset($item->mobile_image)
                ];
            })
        ];
    }
}
