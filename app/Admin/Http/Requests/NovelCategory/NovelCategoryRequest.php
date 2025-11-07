<?php

namespace App\Admin\Http\Requests\NovelCategory;

use App\Admin\Http\Requests\BaseRequest;
use App\Enums\NovelCategory\NovelCategoryStatus;
use BenSampo\Enum\Rules\EnumValue;
use App\Admin\Rules\Category\CategoryParent;

class NovelCategoryRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    protected function methodPost(): array
    {
        return [
            'name' => ['required', 'string'],
            'desc' => ['required', 'string'],
            'avatar' => ['required', 'string'],
            'parent_id' => ['nullable', 'exists:App\Models\NovelCategory,id'],
            'business_id' => ['nullable', 'exists:App\Models\Business,id'],
            'position' => ['nullable', 'integer'],
            'is_public' => ['required'],
        ];
    }

    protected function methodPut(): array
    {
        return [
            'id' => ['required', 'exists:App\Models\NovelCategory,id'],
            'desc' => ['required', 'string'],
            'name' => ['required', 'string'],
            'business_id' => ['nullable', 'exists:App\Models\Business,id'],
            'slug' => ['required'],
            'parent_id' => ['nullable', 'exists:App\Models\NovelCategory,id', new CategoryParent($this->id)],
            'position' => ['nullable', 'integer'],
            'avatar' => ['nullable'],
            'is_public' => ['required']
        ];
    }
    public function messages()
    {
        return [
            'id.required' => 'ID danh mục là bắt buộc.',
            'id.exists' => 'Danh mục không tồn tại.',
            'name.required' => 'Tên danh mục là bắt buộc.',
            'name.string' => 'Tên danh mục phải là chuỗi.',
            'desc.required' => 'Mô tả danh mục là bắt buộc.',
            'desc.string' => 'Mô tả danh mục phải là chuỗi.',
            'avatar.required' => 'Ảnh đại diện danh mục là bắt buộc.',
            'avatar.string' => 'Ảnh đại diện phải là chuỗi.',
            'parent_id.exists' => 'Danh mục cha không hợp lệ.',
            'position.integer' => 'Vị trí phải là số nguyên.',
            'status.required' => 'Trạng thái danh mục là bắt buộc.',
            'status.enum_value' => 'Trạng thái danh mục không hợp lệ.',
            'slug.required' => 'Slug danh mục là bắt buộc.',
            'slug.string' => 'Slug danh mục phải là chuỗi.',
            'is_public.required' => 'Trạng thái hiển thị là bắt buộc.',
            'is_public.boolean' => 'Trạng thái hiển thị không hợp lệ.',
        ];
    }
}
