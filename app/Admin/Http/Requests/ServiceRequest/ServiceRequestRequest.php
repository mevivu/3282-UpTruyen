<?php

namespace App\Admin\Http\Requests\ServiceRequest;

use App\Admin\Http\Requests\BaseRequest;

class ServiceRequestRequest extends BaseRequest
{
    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\ServiceRequest,id'],
            'note' => ['nullable', 'string'],
            'status' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'Vui lòng cung cấp ID yêu cầu dịch vụ.',
            'id.exists' => 'Yêu cầu dịch vụ không tồn tại.',
            'note.string' => 'Ghi chú phải là chuỗi.',
        ];
    }
}
