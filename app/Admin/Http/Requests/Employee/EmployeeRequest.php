<?php

namespace App\Admin\Http\Requests\Employee;

use App\Admin\Http\Requests\BaseRequest;

class EmployeeRequest extends BaseRequest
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
            'lastname' => ['required', 'string'],
            'firstname' => ['required', 'string'],
            'address' => ['nullable', 'string'],
            'phone' => ['required', 'regex:/((09|03|07|08|05)+([0-9]{8})\b)/', 'unique:App\Models\Admin,phone'],
            'password' => ['required', 'string', 'confirmed'],
            'birthday' => ['required', 'date'],
            'gender' => ['required'],
            'avatar' => ['required', 'string'],
            'province_id' => ['required', 'exists:App\Models\Province,id'],
            'ward_id' => ['required', 'exists:App\Models\Ward,id'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Admin,id'],
            'email' => ['required', 'email', 'unique:App\Models\Admin,email,' . $this->id],
            'lastname' => ['required', 'string'],
            'firstname' => ['required', 'string'],
            'address' => ['nullable', 'string'],
            'phone' => ['required', 'regex:/((09|03|07|08|05)+([0-9]{8})\b)/', 'unique:App\Models\Admin,phone,' . $this->id],
            'password' => ['nullable', 'string', 'confirmed'],
            'birthday' => ['nullable', 'date'],
            'gender' => ['nullable'],
            'avatar' => ['nullable', 'string'],
            'province_id' => ['required', 'exists:App\Models\Province,id'],
            'ward_id' => ['required', 'exists:App\Models\Ward,id'],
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

            'lastname.required' => 'Họ là bắt buộc.',
            'lastname.string'   => 'Họ phải là chuỗi ký tự.',

            'firstname.required' => 'Tên là bắt buộc.',
            'firstname.string'   => 'Tên phải là chuỗi ký tự.',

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

            'province_id.exists' => 'Tỉnh/Thành phố không tồn tại.',
            'ward_id.exists' => 'Phường/Xã không tồn tại.',
        ];
    }
}
