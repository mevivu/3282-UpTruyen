<?php

namespace App\Api\V1\Http\Requests\Customer;

use App\Api\V1\Http\Requests\BaseRequest;
use App\Models\Customer;
use Illuminate\Validation\Validator;

class RegisterRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        return [
            'customer_phone' => ['required', 'string', 'regex:/((09|03|07|08|05)+([0-9]{8})\b)/', 'unique:App\Models\Customer,customer_phone'],
            'customer_email' => ['required', 'email'],
            'password' => ['required', 'string', 'confirmed'],

            'customer_lastname' => ['required', 'string'],
            'customer_firstname' => ['required', 'string'],
            'customer_birthday' => ['nullable'],
            'customer_gender' => ['nullable']
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            if ($this->has('customer_email')) {
                $existingCustomer = Customer::where('customer_email', $this->customer_email)
                    ->where('is_email_verified', 1)
                    ->first();

                if ($existingCustomer) {
                    $validator->errors()->add('customer_email', __('customer_email_unique'));
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'customer_phone.required' => __('customer_phone_required'),
            'customer_phone.string'   => __('customer_phone_string'),
            'customer_phone.regex'    => __('customer_phone_regex'),
            'customer_phone.unique'   => __('customer_phone_unique'),

            'password.required' => __('password_required'),
            'password.string'   => __('password_string'),

            'customer_lastname.required' => __('customer_lastname_required'),
            'customer_lastname.string'   => __('customer_lastname_string'),

            'customer_firstname.required' => __('customer_firstname_required'),
            'customer_firstname.string'   => __('customer_firstname_string'),

            'customer_email.email' => __('customer_email_email'),
            'customer_email.unique' => __('customer_email_unique'),

            'customer_email.required' => __('customer_email_required'),

            'customer_gender.required' => __('customer_gender_required'),

            'customer_phone.unique' => __('customer_phone_unique'),
        ];
    }
}
