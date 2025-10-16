<?php

namespace App\Admin\Http\Requests\Permission;

use App\Admin\Http\Requests\BaseRequest;
use BenSampo\Enum\Rules\EnumValue;

class PermissionRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        return [
            'title' => ['required', 'string'],
            'name' => ['required', 'string'],
            'guard_name' => ['required', 'string'],
            'module_id' => ['nullable', 'int'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Permission,id'],
            'title' => ['required', 'string'],
            'name' => ['required', 'string'],
            'guard_name' => ['required', 'string'],
            'module_id' => ['nullable', 'int'],
        ];
    }

    public function messages()
    {
        return [
            'id.required' => 'Vui lòng chọn quyền cần cập nhật.',
            'id.exists' => 'Quyền không tồn tại.',

            'title.required' => 'Tiêu đề không được để trống.',
            'title.string' => 'Tiêu đề phải là chuỗi ký tự.',

            'name.required' => 'Tên quyền không được để trống.',
            'name.string' => 'Tên quyền phải là chuỗi ký tự.',

            'guard_name.required' => 'Guard name không được để trống.',
            'guard_name.string' => 'Guard name phải là chuỗi ký tự.',

            'module_id.integer' => 'Module ID phải là số nguyên.',
        ];
    }
}
