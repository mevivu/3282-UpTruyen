<?php

namespace App\Api\V1\Http\Requests\Customer;

use App\Api\V1\Http\Requests\BaseRequest;

class LogoutRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        return [
        ];
    }
}