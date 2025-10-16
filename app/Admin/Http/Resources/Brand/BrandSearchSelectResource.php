<?php

namespace App\Admin\Http\Resources\Brand;

use Illuminate\Http\Resources\Json\JsonResource;

class BrandSearchSelectResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'text' => 'Thương hiệu: ' . $this->name . ' - Quốc gia: ' . $this->country,
        ];
    }
}
