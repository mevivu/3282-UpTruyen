<?php

namespace App\Api\V1\Http\Requests\Post;

use App\Api\V1\Http\Requests\BaseRequest;

class PostRelatedRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodGet()
    {
        return [
            'page' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1'],
            'title' => ['nullable'],
            'excerpt' => ['nullable'],
            'content' => ['nullable'],
        ];
    }

    public function messages()
    {
        return [
            'page.integer' => __('page_must_be_integer'),
            'page.min' => __('page_must_greater_or_equal_1'),
            'limit.integer' => __('limit_must_be_integer'),
            'limit.min' => __('limit_must_greater_or_equal_1'),
        ];
    }
}
