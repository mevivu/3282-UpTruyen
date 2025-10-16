<?php

namespace App\Admin\Http\Requests\Slider;

use App\Admin\Http\Requests\BaseRequest;
use BenSampo\Enum\Rules\EnumValue;
use App\Enums\Slider\SliderStatus;

class SliderRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        return [
            'status' => ['required', new EnumValue(SliderStatus::class, false)],
            'name' => ['required', 'string'],
            'plain_key' => ['required', 'string', 'unique:App\Models\Slider,plain_key'],
            'desc' => ['nullable'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\Slider,id'],
            'status' => ['required', new EnumValue(SliderStatus::class, false)],
            'name' => ['required', 'string'],
            'plain_key' => ['required', 'string', 'unique:App\Models\Slider,plain_key,' . $this->id],
            'desc' => ['nullable'],
        ];
    }

    public function messages()
    {
        return [
            'id.required' => 'ID slider là bắt buộc.',
            'id.exists' => 'Slider không tồn tại.',
            'status.required' => 'Trạng thái slider là bắt buộc.',
            'status.enum_value' => 'Trạng thái slider không hợp lệ.',
            'name.required' => 'Tên slider là bắt buộc.',
            'name.string' => 'Tên slider phải là chuỗi.',
            'plain_key.required' => 'Plain key là bắt buộc.',
            'plain_key.string' => 'Plain key phải là chuỗi.',
            'plain_key.unique' => 'Plain key đã tồn tại.',
        ];
    }
}
