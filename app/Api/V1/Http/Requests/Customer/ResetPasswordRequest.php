<?php

namespace App\Api\V1\Http\Requests\Customer;

use App\Api\V1\Http\Requests\BaseRequest;

class ResetPasswordRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    protected function methodPost()
    {
        return [
            'customer_email' => [
                'required',
                'exists:App\Models\Customer,customer_email,is_email_verified,1'
            ]
        ];
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    protected function methodPut()
    {
        return [
            'password' => ['required', 'string', 'max:191', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_email.required'   => __('customer_email_required'),
            'customer_email.exists'     => __('customer_email_not_exists'),

            'password.required'   => __('password_required'),
            'password.string'     => __('password_string'),
            'password.max'        => __('password_max'),
            'password.confirmed'  => __('password_confirmed'),
        ];
    }
}
