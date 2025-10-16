<?php

namespace App\Admin\Http\Requests\VehicleBox;

use App\Admin\Http\Requests\BaseRequest;

class VehicleBoxRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'vehicle_id' => ['required', 'exists:App\Models\Vehicle,id'],
            'name' => ['required'],
            'description' => ['nullable'],
            'price' => ['required', 'integer', 'min:0'],
            'is_active' => ['required'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\VehicleBox,id'],
            'vehicle_id' => ['required', 'exists:App\Models\Vehicle,id'],
            'name' => ['required'],
            'description' => ['nullable'],
            'price' => ['required', 'integer', 'min:0'],
            'is_active' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'Vui lòng cung cấp ID thùng xe.',
            'id.exists' => 'Thùng xe không tồn tại.',
            'vehicle_id.required' => 'Vui lòng chọn xe.',
            'vehicle_id.exists' => 'Xe không tồn tại.',
            'name.required' => 'Tên thùng xe là bắt buộc.',
            'price.required' => 'Giá thùng xe là bắt buộc.',
            'price.integer' => 'Giá thùng xe phải là số nguyên.',
            'price.min' => 'Giá thùng xe không được âm.',
        ];
    }
}
