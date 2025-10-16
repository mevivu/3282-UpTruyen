<?php

namespace App\Admin\Http\Requests\Material;

use App\Admin\Http\Requests\BaseRequest;

class MaterialRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'category_id' => ['required', 'exists:App\Models\MaterialCategory,id'],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
            'import_price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'avatar' => ['nullable', 'string'],
            'warning_level' => ['required']
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Material,id'],
            'category_id' => ['required', 'exists:App\Models\MaterialCategory,id'],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
            'import_price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'avatar' => ['nullable', 'string'],
            'warning_level' => ['required']
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'Vui lòng cung cấp ID vật tư.',
            'id.exists' => 'Vật tư không tồn tại.',

            'category_id.required' => 'Danh mục là bắt buộc.',
            'category_id.exists' => 'Danh mục không hợp lệ.',

            'name.required' => 'Tên vật tư là bắt buộc.',
            'name.string' => 'Tên vật tư phải là chuỗi ký tự.',
            'name.max' => 'Tên vật tư không được vượt quá 255 ký tự.',

            'unit.required' => 'Đơn vị tính là bắt buộc.',
            'unit.string' => 'Đơn vị tính phải là chuỗi ký tự.',
            'unit.max' => 'Đơn vị tính không được vượt quá 50 ký tự.',

            'stock.integer' => 'Tồn kho phải là số nguyên.',
            'stock.min' => 'Tồn kho không được âm.',

            'unit_price.numeric' => 'Đơn giá phải là số.',
            'unit_price.min' => 'Đơn giá không được âm.',

            'import_price.numeric' => 'Giá nhập phải là số.',
            'import_price.min' => 'Giá nhập không được âm.',

            'description.string' => 'Mô tả phải là chuỗi ký tự.',

            'avatar.string' => 'Ảnh đại diện phải là chuỗi ký tự.',
            'warning_level.required' => 'Số lượng tối thiểu nhận cảnh báo là bắt buộc'
        ];
    }
}
