<?php

namespace App\Admin\Http\Requests\Vehicle;

use App\Admin\Http\Requests\BaseRequest;

class VehicleRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'name' => ['required'],
            'gallery' => ['required'],
            'brand_id' => ['required', 'exists:App\Models\Brand,id'],
            'vehicle_type_id' => ['required', 'exists:App\Models\VehicleType,id'],
            'customer_id' => ['nullable', 'exists:App\Models\Customer,id'],
            'color' => ['required'],
            'manufacture_year' => ['nullable'],
            'price' => ['required'],
            'description' => ['nullable'],
            'avatar' => ['required'],
            'specifications' => ['nullable'],
            'is_featured' => ['nullable'],
            'vin' => ['nullable'],
            'license_plate' => ['nullable']
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Vehicle,id'],
            'name' => ['required'],
            'gallery' => ['required'],
            'brand_id' => ['required', 'exists:App\Models\Brand,id'],
            'vehicle_type_id' => ['required', 'exists:App\Models\VehicleType,id'],
            'customer_id' => ['nullable', 'exists:App\Models\Customer,id'],
            'color' => ['required'],
            'manufacture_year' => ['required'],
            'price' => ['required'],
            'description' => ['nullable'],
            'avatar' => ['required'],
            'specifications' => ['nullable'],
            'warranty_information' => ['nullable'],
            'is_featured' => ['nullable'],
            'vin' => ['nullable'],
            'license_plate' => ['nullable']
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'   => 'Vui lòng cung cấp ID phương tiện.',
            'id.exists'     => 'Xe không tồn tại.',

            'name.required' => 'Tên phương tiện là bắt buộc.',

            'brand_id.required' => 'Vui lòng chọn thượng hiệu.',
            'brand_id.exists' => 'Thương hiệu không tồn tại.',

            'vehicle_type_id.required' => 'Vui lòng chọn loại phương tiện.',
            'vehicle_type_id.exists' => 'Loại phương tiện không tồn tại.',

            'customer_id.required' => 'Vui lòng chọn khách hàng.',
            'customer_id.exists' => 'Khách hàng không tồn tại.',

            'color.required' => 'Màu phương tiện là bắt buộc.',

            'manufacture_year.required' => 'Năm sản xuất là bắt buộc.',
            'price.required' => 'Giá phương tiện là bắt buộc.',

            'avatar.required' => 'Ảnh đại diện là bắt buộc.',

            'specifications.required' => 'Thông số kỹ thuật là bắt buộc.',

            'is_featured.required' => 'Trạng thái là bắt buộc.',
        ];
    }
}
