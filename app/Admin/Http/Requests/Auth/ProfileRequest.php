<?php

namespace App\Admin\Http\Requests\Auth;

use App\Admin\Http\Requests\BaseRequest;

class ProfileRequest extends BaseRequest
{
    protected function methodPut()
    {
        return [
            // 'firstname' => ['required', 'string', 'max:191'],
            'lastname' => ['required', 'string', 'max:191'],
            'phone' => ['nullable', 'regex:/((09|03|07|08|05)+([0-9]{8})\b)/', 'unique:App\Models\Admin,phone,' . auth('admin')->user()->id],
            'address' => ['nullable'],
            'avatar' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            // 'firstname.required' => 'Họ là bắt buộc.',
            // 'firstname.string'   => 'Họ phải là chuỗi ký tự.',
            // 'firstname.max'      => 'Họ không được vượt quá 191 ký tự.',

            'lastname.required' => 'Tên là bắt buộc.',
            'lastname.string'   => 'Tên phải là chuỗi ký tự.',
            'lastname.max'      => 'Tên không được vượt quá 191 ký tự.',

            'phone.regex'       => 'Số điện thoại không đúng định dạng.',
            'phone.unique'      => 'Số điện thoại đã được sử dụng.',
        ];
    }
}
