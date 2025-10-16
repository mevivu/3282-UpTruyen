<?php

namespace App\Api\V1\Http\Requests\Customer;

use App\Api\V1\Http\Requests\BaseRequest;
use App\Enums\Customer\CustomerGender;
use BenSampo\Enum\Rules\EnumValue;

class UpdateRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPut()
    {
        return [
            'customer_lastname' => ['required', 'string'],
            'customer_firstname' => ['required', 'string'],
            'customer_phone' => ['nullable', 'regex:/((09|03|07|08|05)+([0-9]{8})\b)/', 'unique:App\Models\Customer,customer_phone,' . auth('customer')->id()],
            'customer_email' => ['nullable', 'email', 'unique:App\Models\Customer,customer_email,' . auth('customer')->id()],
            'customer_address' => ['nullable', 'string'],
            'customer_birthday' => ['nullable', 'date'],
            'customer_gender' => ['nullable'],
            'customer_avatar' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_lastname.required' => __('customer_lastname_required'),
            'customer_lastname.string' => __('customer_lastname_string'),

            'customer_firstname.required' => __('customer_firstname_required'),
            'customer_firstname.string' => __('customer_firstname_string'),

            'customer_email.email' => __('customer_email_email'),
            'customer_email.unique' => __('customer_email_unique'),

            'customer_address.string' => __('customer_address_string'),

            'customer_birthday.date' => __('customer_birthday_date'),

            'customer_gender.enum_value' => __('customer_gender_enum_value'),

            'customer_phone.unique' => __('customer_phone_unique'),

            'customer_avatar.string' => __('customer_avatar_string'),
        ];
    }
}
