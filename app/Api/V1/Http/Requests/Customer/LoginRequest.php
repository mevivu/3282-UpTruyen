<?php

namespace App\Api\V1\Http\Requests\Customer;

use App\Api\V1\Http\Requests\BaseRequest;
use App\Models\Customer;

class LoginRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        return [
            'customer_phone' => ['required', 'exists:App\Models\Customer,customer_phone'],
            'password' => 'required',
        ];
    }
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->customer_phone) {
                $customer = Customer::where('customer_phone', $this->customer_phone)->first();
                if ($customer && !$customer->is_email_verified) {
                    $validator->errors()->add('customer_phone', __('account_not_activated'));
                }
            }
        });
    }

    public function messages()
    {
        return [
            'customer_phone.required' => __('customer_phone_required'),
            'customer_phone.exists'   => __('phone_not_exists'),

            'password.required' => __('password_required'),
        ];
    }
}
