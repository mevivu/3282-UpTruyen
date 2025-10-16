<?php

namespace App\Admin\Http\Requests\Slider;

use App\Admin\Http\Requests\BaseRequest;

class SliderItemRequest extends BaseRequest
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
            'slider_id' => ['required', 'exists:App\Models\Slider,id'],
            'link' => ['nullable'],
            'position' => ['required', 'integer'],
            'image' => ['required'],
            'mobile_image' => ['required']
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\SliderItem,id'],
            'slider_id' => ['required', 'exists:App\Models\Slider,id'],
            'title' => ['required', 'string'],
            'link' => ['nullable'],
            'position' => ['required', 'integer'],
            'image' => ['required'],
            'mobile_image' => ['required']
        ];
    }

    public function messages()
    {
        return [
            'id.required' => 'ID mục slider là bắt buộc.',
            'id.exists' => 'Mục slider không tồn tại.',
            'title.required' => 'Tiêu đề là bắt buộc.',
            'title.string' => 'Tiêu đề phải là chuỗi.',
            'slider_id.required' => 'ID slider là bắt buộc.',
            'slider_id.exists' => 'Slider không tồn tại.',
            'position.required' => 'Vị trí là bắt buộc.',
            'position.integer' => 'Vị trí phải là số nguyên.',
            'image.required' => 'Ảnh là bắt buộc.',
            'mobile_image.required' => 'Ảnh di động là bắt buộc.',
        ];
    }
}
