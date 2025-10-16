<?php

namespace App\Admin\Http\Requests\Admin;

use App\Admin\Http\Requests\BaseRequest;
use BenSampo\Enum\Rules\EnumValue;
use App\Enums\Admin\AdminGender;


class AdminRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        return [
            'email' => ['required', 'email', 'unique:App\Models\Admin,email'],
            'fullname' => ['required', 'string'],
            'address' => ['nullable', 'string'],
            'phone' => ['required', 'regex:/((09|03|07|08|05)+([0-9]{8})\b)/', 'unique:App\Models\Admin,phone'],
            'password' => ['required', 'string', 'confirmed'],
            'birthday' => ['nullable', 'date'],
            'gender' => ['nullable', new EnumValue(AdminGender::class, false)],
            'avatar' => ['nullable', 'string'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Admin,id'],
            'email' => ['required', 'email', 'unique:App\Models\Admin,email,' . $this->id],
            'fullname' => ['required', 'string'],
            'address' => ['nullable', 'string'],
            'phone' => ['required', 'regex:/((09|03|07|08|05)+([0-9]{8})\b)/', 'unique:App\Models\Admin,phone,' . $this->id],
            'password' => ['nullable', 'string', 'confirmed'],
            'birthday' => ['nullable', 'date'],
            'gender' => ['nullable', new EnumValue(AdminGender::class, false)],
            'avatar' => ['nullable', 'string'],
            'businesses' => ['nullable', 'array'],
            'businesses.*' => ['nullable', 'exists:App\Models\Business,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'    => 'Vui lòng cung cấp ID quản trị viên.',
            'id.exists'      => 'Quản trị viên không tồn tại.',

            'email.required' => 'Email là bắt buộc.',
            'email.email'    => 'Email không đúng định dạng.',
            'email.unique'   => 'Email đã được sử dụng.',

            'fullname.required' => 'Họ và tên là bắt buộc.',
            'fullname.string'   => 'Họ và tên phải là chuỗi ký tự.',

            'address.string' => 'Địa chỉ phải là chuỗi ký tự.',

            'phone.required' => 'Số điện thoại là bắt buộc.',
            'phone.regex'    => 'Số điện thoại không đúng định dạng.',
            'phone.unique'   => 'Số điện thoại đã được sử dụng.',

            'password.required'  => 'Mật khẩu là bắt buộc.',
            'password.string'    => 'Mật khẩu phải là chuỗi ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',

            'birthday.date' => 'Ngày sinh không đúng định dạng.',

            'gender.enum_value' => 'Giới tính không hợp lệ.',

            'avatar_base64.string' => 'Ảnh đại diện không đúng định dạng.',
        ];
    }
}
