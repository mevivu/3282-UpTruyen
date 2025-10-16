<?php

namespace App\Admin\Http\Requests\Unit;

use App\Admin\Http\Requests\BaseRequest;

class UnitRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'symbol' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Unit,id'],
            'name' => ['required', 'string', 'max:255'],
            'symbol' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'   => 'Vui lòng cung cấp ID đơn vị.',
            'id.exists'     => 'Đơn vị không tồn tại.',

            'name.required' => 'Tên đơn vị là bắt buộc.',
            'name.string' => 'Tên đơn vị phải là chuỗi ký tự.',
            'name.max' => 'Tên đơn vị không được vượt quá 255 ký tự.',

            'symbol.string' => 'Ký hiệu phải là chuỗi ký tự.',
            'symbol.max' => 'Ký hiệu không được vượt quá 20 ký tự.',

            'description.string' => 'Mô tả phải là chuỗi ký tự.',
        ];
    }
}
