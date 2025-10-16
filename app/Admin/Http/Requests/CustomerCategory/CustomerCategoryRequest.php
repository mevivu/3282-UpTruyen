<?php

namespace App\Admin\Http\Requests\CustomerCategory;

use App\Admin\Http\Requests\BaseRequest;

class CustomerCategoryRequest extends BaseRequest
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
            'id' => ['required', 'exists:App\Models\CustomerCategory,id'],
            'name' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'   => 'Vui lòng cung cấp ID loại khách hàng.',
            'id.exists'     => 'Loại khách hàng không tồn tại.',

            'name.required' => 'Tên loại khách hàng là bắt buộc.',
        ];
    }
}
