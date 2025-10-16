<?php

namespace App\Admin\Http\Requests\Auth;

use App\Admin\Http\Requests\BaseRequest;

class ChangePasswordRequest extends BaseRequest
{
    protected function methodPut()
    {
        return [
            'old_password' => ['current_password:admin'],
            'password' => ['required', 'string', 'max:191', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'old_password.current_password' => 'Mật khẩu cũ không chính xác.',

            'password.required'   => 'Mật khẩu mới là bắt buộc.',
            'password.string'     => 'Mật khẩu mới phải là chuỗi ký tự.',
            'password.max'        => 'Mật khẩu mới không được vượt quá 255 ký tự.',
            'password.confirmed'  => 'Mật khẩu xác nhận không khớp.',
        ];
    }
}
