<?php

namespace App\Admin\Http\Requests\Notification;

use App\Admin\Http\Requests\BaseRequest;

class NotificationRequest extends BaseRequest
{
    protected function methodPost(): array
    {
        return [
            'title' => ['required', 'string', 'max:191'],
            'message' => ['required', 'string', 'max:10000'],
            'short_message' => ['required', 'string', 'max:500'],
            'avatar' => ['required'],
            'customer_id' => ['nullable'],
            'employee_id' => ['nullable'],
            'is_email_notification' => ['required'],
            'is_push_notification' => ['required'],
            'role' => ['required'],
        ];
    }

    protected function methodPut(): array
    {
        return [
            'id' => ['required', 'exists:App\Models\Notification,id'],
            'title' => ['required', 'string', 'max:191'],
            'avatar' => ['required'],
            'short_message' => ['required', 'string', 'max:500'],
            'message' => ['required', 'string', 'max:10000'],
        ];
    }

    //with validator
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->isMethod('post')) {
                if (!$this->is_email_notification && !$this->is_push_notification) {
                    $validator->errors()->add('is_email_notification', 'Vui lòng chọn một trong các hình thức thông báo');
                }
            }
        });
    }

    public function messages()
    {
        return [
            'id.required' => 'Vui lòng chọn thông báo.',
            'id.exists' => 'Thông báo không tồn tại.',

            'title.required' => 'Vui lòng nhập tiêu đề thông báo.',
            'title.string' => 'Tiêu đề thông báo phải là một chuỗi ký tự.',
            'title.max' => 'Tiêu đề thông báo không được vượt quá 255 ký tự.',

            'message.required' => 'Vui lòng nhập nội dung thông báo.',
            'message.string' => 'Nội dung thông báo phải là một chuỗi ký tự.',
            'message.max' => 'Nội dung thông báo không được vượt quá 10000 ký tự.',

            'short_message.required' => 'Vui lòng nhập phần mô tả ngắn.',
            'short_message.string' => 'Phần mô tả ngắn phải là một chuỗi ký tự.',
            'short_message.max' => 'Phần mô tả ngắn không được vượt quá 500 ký tự.',

            'avatar.required' => 'Vui lòng chọn ảnh đại diện.',

            'role.required' => 'Vui lòng chọn đối tượng nhận thông báo.',

            'is_email_notification.required' => 'Vui lòng chọn hình thức thông báo qua email.',
            'is_push_notification.required' => 'Vui lòng chọn hình thức thông báo đẩy.',
            'role.required' => 'Vui lòng chọn đối tượng nhận thông báo.',
        ];
    }
}
