<?php

namespace App\Admin\Http\Resources\Customer;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerOrderSearchSelectResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => json_encode([
                'order_customer' => $this->id,
                'order_customer_name' => $this->fullname,
                'order_customer_avatar' => $this->customer_avatar ? asset($this->customer_avatar) : asset('admin/assets/images/noavatar.jpg'),
                'order_customer_phone' => $this->customer_phone,
                'order_customer_email' => $this->customer_email,
                'order_customer_address' => $this->customer_address,
                'order_customer_birthday' => $this->customer_birthday,
                'order_customer_gender' => $this->customer_gender,

            ]),
            'text' => '#' . $this->id . ' - ' . $this->customer_lastname . ' ' . $this->customer_firstname . ' - ' . $this->customer_phone,
        ];
    }
}
