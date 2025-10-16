<?php

namespace App\Admin\Http\Requests\Service;

use App\Admin\Http\Requests\BaseRequest;
use App\Enums\Service\ServiceType;
use BenSampo\Enum\Rules\EnumValue;

class ServiceRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'name' => ['required', 'string'],
            'type' => ['required'],
            'vehicle_type_id' => ['required', 'exists:App\Models\VehicleType,id'],
            'material_id' => ['nullable', 'array'],
            'material_id.*' => ['nullable', 'exists:App\Models\Material,id'],
            'from_price' => ['required'],
            'to_price' => ['required'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Service,id'],
            'name' => ['required', 'string'],
            'type' => ['required'],
            'vehicle_type_id' => ['required', 'exists:App\Models\VehicleType,id'],
            'material_id' => ['nullable', 'array'],
            'material_id.*' => ['nullable', 'exists:App\Models\Material,id'],
            'from_price' => ['required'],
            'to_price' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'Vui lòng cung cấp ID dịch vụ.',
            'id.exists' => 'Dịch vụ không tồn tại.',
            'name.required' => 'Tên dịch vụ là bắt buộc.',
            'name.string' => 'Tên dịch vụ phải là chuỗi.',
            'type.required' => 'Loại dịch vụ là bắt buộc.',
            'from_price.required' => 'Giá từ là bắt buộc.',
            'to_price.required' => 'Giá đến là bắt buộc.',
            'vehicle_type_id.required' => 'Loại xe là bắt buộc.',
            'vehicle_type_id.exists' => 'Loại xe không tồn tại.',

            'material_id.array' => 'Danh sách vật tư phải là một mảng.',
            'material_id.*.exists' => 'Vật tư không tồn tại.',
        ];
    }
}
