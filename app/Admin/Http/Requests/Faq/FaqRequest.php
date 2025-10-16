<?php

namespace App\Admin\Http\Requests\Faq;

use App\Admin\Http\Requests\BaseRequest;

class FaqRequest extends BaseRequest
{
    public function methodPost()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ];
    }

    public function methodPut()
    {
        return [
            'id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ];
    }

    public function attributes()
    {
        return [
            'title' => __('title'),
            'content' => __('content'),
        ];
    }
}
