<?php

namespace App\Api\V1\Http\Requests\Customer;

use App\Api\V1\Http\Requests\BaseRequest;

class UpdatePasswordRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    protected function methodPut()
    {
        return [
            'old_password' => ['current_password'],
            'password' => ['required', 'string', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'old_password.required'        => __('old_password_required'),
            'old_password.current_password' => __('old_password_current_password'),

            'password.required'            => __('password_required'),
            'password.string'              => __('password_string'),
            'password.confirmed'           => __('password_confirmed'),
        ];
    }
}
