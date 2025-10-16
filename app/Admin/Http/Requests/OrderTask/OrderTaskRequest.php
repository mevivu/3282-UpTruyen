<?php

namespace App\Admin\Http\Requests\OrderTask;

use App\Admin\Http\Requests\BaseRequest;

class OrderTaskRequest extends BaseRequest
{
    public function methodPost()
    {
        return [
            'order_id' => ['required', 'exists:orders,id'],
            'role_name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ];
    }

    public function methodPut()
    {
        return [
            'id' => ['required', 'integer'],
            'employee_note' => ['nullable'],
            'status' => ['required'],
            'materials' => ['nullable', 'array'],
            'admin_id' => ['nullable', 'exists:App\Models\Admin,id'],
        ];
    }
}
