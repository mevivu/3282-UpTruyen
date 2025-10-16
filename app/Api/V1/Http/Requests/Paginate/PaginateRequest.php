<?php

namespace App\Api\V1\Http\Requests\Paginate;

use App\Api\V1\Http\Requests\BaseRequest;
use App\Enums\Notification\NotificationStatus;
use Illuminate\Validation\Rules\Enum;

class PaginateRequest extends BaseRequest
{
    protected function methodGet(): array
    {
        return [

            'page' => ['nullable'],
            'limit' => ['nullable'],
            'status' => ['nullable', new Enum(NotificationStatus::class)],
        ];
    }

    public function messages()
    {
        return [
            'status.enum' => __('status_invalid'),
            'page.integer' => __('page_must_be_integer'),
            'limit.integer' => __('limit_must_be_integer'),
        ];
    }
}
