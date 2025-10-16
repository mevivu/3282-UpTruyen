<?php

namespace App\Api\V1\Http\Requests\ServiceRequest;

use App\Api\V1\Http\Requests\BaseRequest;
use App\Models\Vehicle;
use App\Models\ServiceRequest;
use Carbon\Carbon;
use Illuminate\Validation\Validator;
use App\Enums\Service\ServiceType;
use App\Enums\ServiceRequest\ServiceRequestStatus;

class WarrantyRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'vehicle_id' => ['required', 'exists:App\Models\Vehicle,id'],
            'date' => ['required', 'after:today'],
            'images' => ['nullable', 'array'],
            'note' => ['nullable'],
            'vehicle_condition_note' => ['nullable'],
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $customer = auth('customer')->user();

            if ($this->isMethod('post') && $this->has('vehicle_id')) {
                $vehicle = Vehicle::find($this->vehicle_id);
                if ($vehicle && $vehicle->customer_id !== $customer->id) {
                    $validator->errors()->add('vehicle_id', __('Xe không thuộc về bạn'));
                }

                // Check for existing pending warranty request
                if ($vehicle) {
                    $pendingWarrantyRequest = ServiceRequest::where('vehicle_id', $vehicle->id)
                        ->where('customer_id', $customer->id)
                        ->where('type', ServiceType::Warranty->value)
                        ->where('status', ServiceRequestStatus::Pending->value)
                        ->first();

                    if ($pendingWarrantyRequest) {
                        $validator->errors()->add('vehicle_id', __('Bạn đã gửi yêu cầu bảo hành, hãy chờ chúng tôi xử lý'));
                    }
                }

                // Check warranty period
                if ($vehicle) {
                    $currentDate = Carbon::parse($this->date);
                    if ($vehicle->warranty_start_date && $vehicle->warranty_end_date) {
                        $warrantyStart = Carbon::parse($vehicle->warranty_start_date);
                        $warrantyEnd = Carbon::parse($vehicle->warranty_end_date);

                        if ($currentDate->lt($warrantyStart) || $currentDate->gt($warrantyEnd)) {
                            $validator->errors()->add('vehicle_id', __('Xe không trong thời gian bảo hành'));
                        }
                    } else {
                        $validator->errors()->add('vehicle_id', __('Xe chưa có thông tin bảo hành'));
                    }
                }
            }

            if ($this->isMethod('delete') && $this->has('id')) {
                $serviceRequest = ServiceRequest::find($this->id);
                if ($serviceRequest) {
                    // Check if service request belongs to current customer
                    if ($serviceRequest->vehicle && $serviceRequest->vehicle->customer_id !== $customer->id) {
                        $validator->errors()->add('id', __('Yêu cầu dịch vụ không thuộc về bạn'));
                    }

                    // Check if status is pending
                    if ($serviceRequest->status !== 'pending') {
                        $validator->errors()->add('id', __('Chỉ có thể hủy yêu cầu đang chờ xử lý'));
                    }
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'vehicle_id.required' => __('vehicle_id_required'),
            'date.after' => __('Ngày bảo hành phải lớn hơn ngày hiện tại'),
            'date.required' => __('date_required'),
            'images.nullable' => __('images_nullable'),
            'note.nullable' => __('note_nullable'),
            'vehicle_condition_note.nullable' => __('vehicle_condition_note_nullable'),
            'id.required' => __('id_required'),
            'id.exists' => __('id_exists'),
        ];
    }
}
