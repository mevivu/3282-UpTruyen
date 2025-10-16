<?php

namespace App\Api\V1\Http\Requests\Review;

use App\Api\V1\Http\Requests\BaseRequest;
use App\Models\ServiceRequest;
use Illuminate\Contracts\Validation\Validator;

class ReviewRequest extends BaseRequest
{
    protected function methodPost()
    {
        return [
            'service_request_id' => ['required', 'exists:App\Models\ServiceRequest,id'],
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'content' => ['nullable']
        ];
    }

    protected function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $serviceRequest = ServiceRequest::find($this->service_request_id);
            if ($serviceRequest) {
                if ($serviceRequest->is_reviewed == 1) {
                    $validator->errors()->add('service_request_id', __('Bạn đã đánh giá đơn này rồi'));
                }
                if ($serviceRequest->status != 'completed') {
                    $validator->errors()->add('service_request_id', __('Chỉ được đánh giá đơn đã hoàn thành'));
                }
            }
        });
    }

    public function messages()
    {
        return [
            'service_request_id.required' => __('review_service_request_required'),
            'service_request_id.exists' => __('review_service_request_not_found'),

            'rating.required' => __('review_rating_required'),
            'rating.numeric' => __('review_rating_numeric'),
            'rating.min' => __('review_rating_min'),
            'rating.max' => __('review_rating_max'),
        ];
    }
}
