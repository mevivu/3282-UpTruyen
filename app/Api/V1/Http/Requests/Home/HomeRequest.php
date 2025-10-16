<?php

namespace App\Api\V1\Http\Requests\Home;

use App\Api\V1\Http\Requests\BaseRequest;

class HomeRequest extends BaseRequest
{
    protected function methodGet()
    {
        return [
            'business' => ['nullable', 'exists:businesses,id'],
        ];
    }

    public function messages()
    {
        return [
            'business.exists' => __('business_not_exists'),
        ];
    }
}
