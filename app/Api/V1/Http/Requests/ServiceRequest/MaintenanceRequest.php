<?php

namespace App\Api\V1\Http\Requests\ServiceRequest;

use App\Api\V1\Http\Requests\BaseRequest;
use App\Models\Vehicle;
use App\Models\ServiceRequest;
use Illuminate\Validation\Validator;
use App\Enums\Service\ServiceType;
use App\Enums\ServiceRequest\ServiceRequestStatus;
use App\Models\Service;

class MaintenanceRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'vehicle_id' => ['required', 'exists:App\Models\Vehicle,id'],
            'date' => ['required', 'after:today'],
            'images' => ['nullable', 'array'],
            'note' => ['nullable'],
            'vehicle_condition_note' => ['nullable'],
            'service_id' => ['required', 'array'],
            'service_id.*' => ['required', 'exists:App\Models\Service,id'],
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $customer = auth('customer')->user();

            $vehicle = Vehicle::find($this->vehicle_id);
            if ($vehicle && $vehicle->customer_id !== $customer->id) {
                $validator->errors()->add('vehicle_id', __('Xe không thuộc về bạn'));
            }

            // Check for pending maintenance request
            if ($vehicle) {
                $pendingRequest = ServiceRequest::where('vehicle_id', $vehicle->id)
                    ->where('customer_id', $customer->id)
                    ->where('type', ServiceType::Maintenance->value)
                    ->where('status', ServiceRequestStatus::Pending->value)
                    ->first();

                if ($pendingRequest) {
                    $validator->errors()->add('vehicle_id', __('Bạn đã gửi yêu cầu bảo dưỡng, hãy chờ chúng tôi xử lý'));
                }
            }

            // Check all services are maintenance type and match vehicle_type_id
            if ($vehicle && $this->has('service_id') && is_array($this->service_id)) {
                $invalidService = false;
                foreach ($this->service_id as $serviceId) {
                    $service = Service::find($serviceId);
                    if (
                        !$service ||
                        $service->type != ServiceType::Maintenance->value ||
                        $service->vehicle_type_id != $vehicle->vehicle_type_id
                    ) {
                        $invalidService = true;
                        break;
                    }
                }
                if ($invalidService) {
                    $validator->errors()->add('service_id', __('Dịch vụ không hợp lệ'));
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'vehicle_id.required' => __('vehicle_id_required'),
            'date.after' => __('Ngày bảo dưỡng phải lớn hơn ngày hiện tại'),
            'date.required' => __('date_required'),
            'images.nullable' => __('images_nullable'),
            'note.nullable' => __('note_nullable'),
            'vehicle_condition_note.nullable' => __('vehicle_condition_note_nullable'),
            'id.required' => __('id_required'),
            'id.exists' => __('id_exists'),
        ];
    }
}
