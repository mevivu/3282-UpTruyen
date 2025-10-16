<?php

namespace App\Http\Requests\Customer;

use App\Admin\Http\Requests\BaseRequest;
use Illuminate\Contracts\Validation\Validator;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ResetPasswordRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    protected function methodGet()
    {
        return [
            'code' =>['required', 'exists:App\Models\Customer,code'],
            'token' =>['required', 'exists:App\Models\Customer,token_get_password']
        ];
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    protected function methodPut()
    {
        return [
            'code' =>['required', 'exists:App\Models\Customer,code'],
            'token' =>['required', 'exists:App\Models\Customer,token_get_password'],
            'password' => ['required', 'string', 'confirmed'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new NotFoundHttpException('Not Found', null, 404);
    }
}