<?php

namespace App\Api\V1\Http\Resources\Customer;

use App\Api\V1\Http\Resources\CustomerAddress\CustomerAddressResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'customer_lastname' => $this->customer_lastname,
            'customer_firstname' => $this->customer_firstname,
            'customer_phone' => $this->customer_phone,
            'customer_email' => $this->customer_email,
            'customer_address' => $this->customer_address,
            'customer_birthday' => $this->customer_birthday,
            'customer_gender' => $this->customer_gender,
            'customer_avatar' => asset($this->customer_avatar),
            'customer_deviceToken' => $this->customer_deviceToken,
            'province' => $this->province,
            'ward' => $this->ward
        ];
    }
}
