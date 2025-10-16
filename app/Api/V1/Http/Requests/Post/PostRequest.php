<?php

namespace App\Api\V1\Http\Requests\Post;

use App\Api\V1\Http\Requests\BaseRequest;

class PostRequest extends BaseRequest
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
            'category' => ['required', 'integer', 'exists:App\Models\PostCategory,id'],
            'title' => ['nullable'],
            'excerpt' => ['nullable'],
            'content' => ['nullable'],
        ];
    }

    public function messages()
    {
        return [
            'page.integer' => __('page_must_be_integer'),
            'page.min' => __('page_min_value'),

            'limit.integer' => __('limit_must_be_integer'),
            'limit.min' => __('limit_min_value'),

            'category.required' => __('category_required'),
            'category.integer' => __('category_must_be_integer'),
            'category.exists' => __('category_not_exists'),
        ];
    }
}
