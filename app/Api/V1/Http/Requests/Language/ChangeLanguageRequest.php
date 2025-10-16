<?php

namespace App\Api\V1\Http\Requests\Language;

use App\Api\V1\Http\Requests\BaseRequest;

class ChangeLanguageRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        return [
            'lang' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'lang.required' => __('language_required'),
        ];
    }
}
