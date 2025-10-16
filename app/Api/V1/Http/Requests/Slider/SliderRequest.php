<?php

namespace App\Api\V1\Http\Requests\Slider;

use App\Api\V1\Http\Requests\BaseRequest;

class SliderRequest extends BaseRequest
{
    protected function methodGet()
    {
        return [
            'key' => ['reqiured', 'exists:App\Models\Slider,id']
        ];
    }


    public function messages()
    {
        return [
            'key.required' => __('slider_key_required'),
            'key.exists'   => __('slider_not_exists'),
        ];
    }
}
