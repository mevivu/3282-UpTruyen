<?php

namespace App\Api\V1\Http\Requests\Customer;

use App\Api\V1\Http\Requests\BaseRequest;

class ResendOTPRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'email' => ['required', 'email', 'exists:App\Models\Customer,customer_email'],
        ];
    }

    public function messages()
    {
        return [
            'email.required' => __('email_required'),
            'email.email' => __('email_email'),
            'email.max' => __('email_max'),
            'email.exists' => __('email_not_exists'),
        ];
    }
}
