<?php

namespace App\Admin\Http\Requests\MaterialCategory;

use App\Admin\Http\Requests\BaseRequest;

class MaterialCategoryRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\MaterialCategory,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'   => 'Vui lòng cung cấp ID danh mục vật tư.',
            'id.exists'     => 'Danh mục vật tư không tồn tại.',

            'name.required' => 'Tên danh mục vật tư là bắt buộc.',
            'name.string' => 'Tên danh mục vật tư phải là chuỗi ký tự.',
            'name.max' => 'Tên danh mục vật tư không được vượt quá 255 ký tự.',

            'description.string' => 'Mô tả phải là chuỗi ký tự.',
        ];
    }
}
