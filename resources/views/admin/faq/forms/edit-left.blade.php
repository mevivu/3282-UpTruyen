<div class="col-12 col-md-9">
    <div class="card mb-3">
        <div class="card-header">
            <h2 class="mb-0">{{ __('Thông tin Câu hỏi thường gặp') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="control-label"><i class="ti ti-ruler"></i> {{ __('Tên Câu hỏi thường gặp') }}: <span
                        class="text-danger">*</span></label>
                <x-input name="title" placeholder="{{ __('Tên Câu hỏi thường gặp') }}" :required="true"
                    :value="old('title', $instance->title)" />
            </div>

            <div class="mb-3">
                <label class="control-label"><i class="ti ti-file-description"></i> {{ __('Nội dung') }}:</label>
                <x-textarea rows="3" class="ckeditor" name="content" placeholder="{{ __('Nội dung') }}"
                    :value="old('content', $instance->content)">
                    {{ old('content', $instance->content) }}
                </x-textarea>
            </div>

        </div>
    </div>
</div>
