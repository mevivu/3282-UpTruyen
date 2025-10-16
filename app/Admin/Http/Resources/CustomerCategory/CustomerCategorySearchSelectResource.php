<?php

namespace App\Admin\Http\Resources\CustomerCategory;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerCategorySearchSelectResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'text' => 'Loại khách hàng: ' . $this->name
        ];
    }
}
