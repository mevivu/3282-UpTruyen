<?php

namespace App\Admin\Http\Requests\VehicleType;

use App\Admin\Http\Requests\BaseRequest;

class VehicleTypeRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'name' => ['required'],
            'description' => ['nullable'],
            'fuel_type' => ['required'],
            'transmission' => ['required'],
            'seats' => ['required'],
            'avatar' => ['nullable'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\VehicleType,id'],
            'name' => ['required'],
            'description' => ['nullable'],
            'fuel_type' => ['required'],
            'transmission' => ['required'],
            'seats' => ['required'],
            'avatar' => ['nullable'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'   => 'Vui lòng cung cấp ID thương hiệu.',
            'id.exists'     => 'Thương hiệu không tồn tại.',

            'name.required' => 'Tên thương hiệu là bắt buộc.',

            'fuel_type.required' => 'Loại nhiên liệu là bắt buộc.',
            'transmission.required' => 'Hộp số là bắt buộc.',
            'seats.required' => 'Số ghế là bắt buộc.',
        ];
    }
}
