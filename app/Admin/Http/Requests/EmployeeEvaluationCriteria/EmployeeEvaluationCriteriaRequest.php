<?php

namespace App\Admin\Http\Requests\EmployeeEvaluationCriteria;

use App\Admin\Http\Requests\BaseRequest;

class EmployeeEvaluationCriteriaRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost()
    {
        return [
            'name' => ['required', 'string'],
            'department' => ['nullable', 'string'],
            'score' => ['required', 'integer'],
        ];
    }

    protected function methodPut()
    {
        return [
            'id' => ['required', 'exists:App\Models\EmployeeEvaluationCriteria,id'],
            'name' => ['required', 'string'],
            'department' => ['nullable', 'string'],
            'score' => ['required', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'    => 'Vui lòng cung cấp ID tiêu chí đánh giá.',
            'id.exists'      => 'Tiêu chí đánh giá không tồn tại.',

            'name.required' => 'Tên tiêu chí đánh giá là bắt buộc.',
            'name.string'   => 'Tên tiêu chí đánh giá phải là chuỗi ký tự.',

            'department.string' => 'Phòng ban phải là chuỗi ký tự.',
            'department.max' => 'Phòng ban không được vượt quá 255 ký tự.',

            'score.required' => 'Điểm chuẩn là bắt buộc.',
            'score.integer' => 'Điểm chuẩn phải là số nguyên.',
        ];
    }
}
