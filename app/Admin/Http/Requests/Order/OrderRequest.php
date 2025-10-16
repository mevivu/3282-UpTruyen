<?php

namespace App\Admin\Http\Requests\Order;

use App\Admin\Http\Requests\BaseRequest;
use App\Enums\Order\OrderStatus;
use App\Models\Order;

class OrderRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'admin_id' => ['nullable', 'exists:App\Models\Admin,id'],
            'customer_id' => ['required', 'exists:App\Models\Customer,id'],
            'type' => ['required', 'string'],
            'design_requirements' => ['nullable', 'string'],
            'vehicle_id' => ['required', 'exists:App\Models\Vehicle,id'],
            'commission' => ['nullable', 'numeric', 'min:0'],
            'delivery_time' => ['nullable', 'date'],
            'status' => ['nullable', 'string'],
            'rejection_reason' => ['nullable', 'string'],
            'vehicle_box_id' => ['nullable'],
            'vehicle_box_id.*' => ['nullable', 'exists:App\Models\VehicleBox,id'],
            'payment_status' => ['nullable'],
            'payment_method' => ['nullable']
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Order,id'],
            'design_requirements' => ['nullable', 'string'],
            'commission' => ['nullable', 'numeric', 'min:0'],
            'delivery_time' => ['nullable', 'date'],
            'status' => ['nullable', 'string'],
            'rejection_reason' => ['nullable', 'string'],
            'payment_status' => ['nullable'],
            'payment_method' => ['nullable']
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (isManager() && $this->isMethod('PUT')) {
                $orderId = $validator->getData()['id'] ?? null;
                $newStatus = $validator->getData()['status'] ?? null;

                if ($orderId) {
                    $order = Order::find($orderId);

                    if ($order) {
                        // Nếu manager cố gắng hoàn thành đơn hàng
                        if ($newStatus == OrderStatus::Completed->value && $order->status != $newStatus) {
                            $validator->errors()->add('status', 'Bạn không có quyền hoàn thành đơn hàng');
                        }

                        // Nếu đơn hàng đã hoàn thành và cố gắng cập nhật về trạng thái khác
                        if ($order->status == OrderStatus::Completed->value && $newStatus != OrderStatus::Completed->value) {
                            $validator->errors()->add('status', 'Không thể thay đổi trạng thái của đơn hàng đã hoàn thành');
                        }
                    }
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'admin_id.required' => __('admin_required'),
            'customer_id.required' => __('customer_required'),
            'type.required' => __('order_type_required'),
            'vehicle_id.exists' => __('vehicle_not_found'),
            'commission.numeric' => __('commission_must_be_numeric'),
            'commission.min' => __('commission_must_be_positive'),
            'delivery_time.date' => __('delivery_time_must_be_valid_date'),
        ];
    }
}
