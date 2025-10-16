<div class="col-12 col-md-9">
    <div class="card">
        <div class="card-header justify-content-between">
            <h2 class="mb-0">{{ __('Thông tin thông báo') }}</h2>
        </div>
        <div class="row card-body">
            <!-- title -->
            <div class="col-12">
                <div class="mb-3">
                    <label for=""><i class="ti ti-pencil"></i> {{ __('Tiêu đề') }} <span
                            class="text-danger">*</span></label>
                    <x-input :value="$instance->title" name="title" :required="true" :placeholder="__('Tiêu đề')" />
                </div>
            </div>
            <div class="col-12">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-message"></i>
                        {{ __('Mô tả ngắn') }} <span class="text-danger">*</span></label>
                    <textarea name="short_message" class="form-control">
                     {{ $instance->short_message }}
                    </textarea>
                </div>
            </div>
            <!-- message -->
            <div class="col-12">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-message"></i>
                        {{ __('Nội dung thông báo') }} <span class="text-danger">*</span></label>
                    <textarea name="message" class="ckeditor visually-hidden">{{ $instance->message }}</textarea>
                </div>
            </div>
        </div>
    </div>
</div>
