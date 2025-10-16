<?php

namespace App\Admin\Http\Requests\Auth;

use App\Admin\Http\Requests\BaseRequest;

class ResetPasswordRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'email' => ['required', 'email', 'exists:App\Models\Admin,email'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'Vui lòng nhập email.',
            'email.email'       => 'Email không đúng định dạng.',
            'email.exists'      => 'Email không tồn tại.',
        ];
    }
}
