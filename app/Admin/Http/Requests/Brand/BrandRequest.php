<?php

namespace App\Admin\Http\Requests\Brand;

use App\Admin\Http\Requests\BaseRequest;

class BrandRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'name' => ['required'],
            'country' => ['required'],
            'logo' => ['nullable'],
            'description' => ['nullable'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Brand,id'],
            'name' => ['required'],
            'country' => ['required'],
            'logo' => ['nullable'],
            'description' => ['nullable'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'   => 'Vui lòng cung cấp ID thương hiệu.',
            'id.exists'     => 'Thương hiệu không tồn tại.',

            'name.required' => 'Tên thương hiệu là bắt buộc.',
            'country.required' => 'Quốc gia là bắt buộc.',
        ];
    }
}
