<?php

namespace App\Admin\Http\Requests\Novel;

use App\Admin\Http\Requests\BaseRequest;

class NovelRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost(): array
    {
        return [
            'categories_id' => ['nullable', 'array'],
            'categories_id.*' => ['nullable', 'exists:App\Models\NovelCategory,id'],
            'admin_categories_id' => ['nullable', 'array'],
            'admin_categories_id.*' => ['nullable', 'exists:App\Models\NovelCategory,id'],
            'business_id' => ['nullable', 'exists:App\Models\Business,id'],
            'title' => ['required', 'string'],
            'image' => ['required'],
            'is_featured' => ['nullable'],
            'is_public' => ['required'],
            'excerpt' => ['nullable'],
            'content' => ['nullable']
        ];
    }

    protected function methodPut(): array
    {
        return [
            'id' => ['required', 'exists:App\Models\Novel,id'],
            'categories_id' => ['nullable', 'array'],
            'categories_id.*' => ['nullable', 'exists:App\Models\NovelCategory,id'],
            'admin_categories_id' => ['nullable', 'array'],
            'admin_categories_id.*' => ['nullable', 'exists:App\Models\NovelCategory,id'],
            'business_id' => ['nullable', 'exists:App\Models\Business,id'],
            'title' => ['required', 'string'],
            'image' => ['nullable'],
            'is_featured' => ['nullable'],
            'is_public' => ['required'],
            'excerpt' => ['nullable'],
            'content' => ['nullable'],
        ];
    }

    public function messages()
    {
        return [
            'id.required' => 'ID bài viết là bắt buộc.',
            'id.exists' => 'Bài viết không tồn tại.',

            'categories_id.array' => 'Danh mục phải là mảng.',
            'categories_id.*.exists' => 'Danh mục không hợp lệ.',

            'admin_categories_id.array' => 'Danh mục đặt gì phải là mảng.',
            'admin_categories_id.*.exists' => 'Danh mục đặt gì không hợp lệ.',

            'business_id.exists' => 'Doanh nghiệp không tồn tại.',

            'title.required' => 'Tiêu đề bài viết là bắt buộc.',
            'title.string' => 'Tiêu đề bài viết phải là chuỗi.',

            'image.required' => 'Ảnh bài viết là bắt buộc.',

            'is_public.required' => 'Trạng thái công khai là bắt buộc.',
            'is_promotion.required' => 'Trạng thái khuyến mãi là bắt buộc.',

            'excerpt.string' => 'Phần trích dẫn phải là chuỗi.',
            'content.string' => 'Nội dung bài viết phải là chuỗi.',
        ];
    }
}
