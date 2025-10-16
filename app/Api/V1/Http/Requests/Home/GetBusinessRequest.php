<?php

namespace App\Api\V1\Http\Requests\Home;

use App\Api\V1\Http\Requests\BaseRequest;

class GetBusinessRequest extends BaseRequest
{
    protected function methodGet()
    {
        return [
            'business_name' => ['nullable'],
        ];
    }
}
