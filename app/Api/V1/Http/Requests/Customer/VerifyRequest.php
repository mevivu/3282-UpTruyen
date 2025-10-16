<?php

namespace App\Api\V1\Http\Requests\Customer;

use App\Api\V1\Http\Requests\BaseRequest;

class VerifyRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'customer_email' => ['required', 'exists:App\Models\Customer,customer_email'],
            'token_active_account' => ['required']
        ];
    }
    public function messages()
    {
        return [
            'customer_email.required' => __('customer_email_required'),
            'customer_email.exists' => __('customer_email_not_exists'),
            'token_active_account.required' => __('token_active_account_required'),
        ];
    }
}
