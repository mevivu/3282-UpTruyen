<?php

namespace App\Admin\Http\Resources\Customer;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerSearchSelectResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'text' => '#' . $this->id . ' - ' . $this->customer_lastname . ' ' . $this->customer_firstname . ' - ' . $this->customer_phone
        ];
    }
}
