<?php

namespace App\Admin\Http\Requests\Department;

use App\Admin\Http\Requests\BaseRequest;

class DepartmentRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'name' => ['required'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Department,id'],
            'name' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'   => 'Vui lòng cung cấp ID phòng ban.',
            'id.exists'     => 'Phòng ban không tồn tại.',

            'name.required' => 'Tên phòng ban là bắt buộc.',
        ];
    }
}
