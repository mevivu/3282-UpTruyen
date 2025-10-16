<?php

namespace App\Api\V1\Http\Requests\Customer;

use App\Api\V1\Http\Requests\BaseRequest;

class PasswordResetUpdateRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'customer_email' => ['required', 'exists:App\Models\Customer,customer_email'],
            'password' => ['required', 'string', 'confirmed'],
        ];
    }

    public function messages()
    {
        return [
            'customer_email.required'      => __('customer_email_required'),
            'customer_email.exists'        => __('customer_email_not_exists'),

            'password.required'   => __('password_required'),
            'password.string'     => __('password_string'),
            'password.confirmed'  => __('password_confirmed'),
        ];
    }
}
