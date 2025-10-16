<?php

namespace App\Admin\Http\Requests\WarrantyOrder;

use App\Admin\Http\Requests\BaseRequest;

class WarrantyOrderRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'accountant_id' => ['required', 'exists:App\Models\Admin,id'],
            'production_id' => ['required', 'exists:App\Models\Admin,id'],
            'customer_id' => ['required', 'exists:App\Models\Customer,id'],
            'vehicle_id' => ['required', 'exists:App\Models\Vehicle,id'],
            'service_id' => ['required', 'array'],
            'service_id.*' => ['required', 'exists:App\Models\Service,id'],
            'service_request_id' => ['nullable', 'exists:App\Models\ServiceRequest,id'],
            'job_description' => ['nullable', 'string'],
            'total_labor_amount' => ['nullable', 'numeric', 'min:0'],
            'total_material_amount' => ['nullable', 'numeric', 'min:0'],

            'materials' => ['nullable', 'array'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\WarrantyOrder,id'],
            'accountant_id' => ['required', 'exists:App\Models\Admin,id'],
            'production_id' => ['required', 'exists:App\Models\Admin,id'],
            'customer_id' => ['required', 'exists:App\Models\Customer,id'],
            'vehicle_id' => ['required', 'exists:App\Models\Vehicle,id'],
            'is_accounting_done' => ['nullable', 'boolean'],
            'is_production_done' => ['nullable', 'boolean'],
            'job_description' => ['nullable', 'string'],
            'total_labor_amount' => ['nullable', 'numeric', 'min:0'],
            'total_material_amount' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'accountant_id.required' => __('accountant_required'),
            'production_id.required' => __('production_required'),
            'customer_id.required' => __('customer_required'),
            'vehicle_id.required' => __('vehicle_required'),
            'service_id.required' => __('service_required'),
        ];
    }
}
