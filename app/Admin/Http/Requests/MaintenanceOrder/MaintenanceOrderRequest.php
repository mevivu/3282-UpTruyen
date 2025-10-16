<?php

namespace App\Admin\Http\Requests\MaintenanceOrder;

use App\Admin\Http\Requests\BaseRequest;

class MaintenanceOrderRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'accountant_id' => ['required', 'exists:App\Models\Admin,id'],
            'production_id' => ['required', 'exists:App\Models\Admin,id'],
            'customer_id' => ['required', 'exists:App\Models\Customer,id'],
            'service_id' => ['required', 'array'],
            'service_id.*' => ['required', 'exists:App\Models\Service,id'],
            'vehicle_id' => ['required', 'exists:App\Models\Vehicle,id'],
            'service_request_id' => ['nullable', 'exists:App\Models\ServiceRequest,id'],
            'payment_method' => ['required'],
            'job_description' => ['nullable', 'string'],
            'total_labor_amount' => ['nullable', 'numeric', 'min:0'],
            'total_material_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_proof' => ['nullable', 'string'],

            'materials' => ['nullable', 'array'],
            'payment_status' => ['nullable']

        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\MaintenanceOrder,id'],
            'is_accounting_done' => ['nullable', 'boolean'],
            'is_production_done' => ['nullable', 'boolean'],
            'job_description' => ['nullable', 'string'],
            'total_labor_amount' => ['nullable', 'numeric', 'min:0'],
            'total_material_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_proof' => ['nullable', 'string'],
            'payment_status' => ['nullable']

        ];
    }

    public function messages(): array
    {
        return [
            'accountant_id.required' => __('accountant_required'),
            'production_id.required' => __('production_required'),
            'customer_id.required' => __('customer_required'),
            'service_id.required' => __('service_required'),
            'vehicle_id.required' => __('vehicle_required'),
            'payment_method.required' => __('payment_method_required'),
        ];
    }
}
