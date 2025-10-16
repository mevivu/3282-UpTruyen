<div class="col-12 col-md-9">
    <div class="card">
        <div class="card-header justify-content-between">
            <h2 class="mb-0">{{ __('Thông tin thông báo') }}</h2>
        </div>
        <div class="row card-body">
            <div class="mb-3">
                <label class="mb-1" for=""><i class="ti ti-users"></i>
                    {{ __('Đối tượng nhận thông báo') }}
                    <span class="text-danger">*</span></label>
                <x-select class="notification-role" name="role" :required="true">
                    <x-select-option :title="__('Chọn đối tượng')" />
                    @foreach ($roles as $role)
                        <x-select-option :value="$role->name" :title="$role->title" />
                    @endforeach
                </x-select>
            </div>
            <div style="display: none" id="notification-customer-select" class="col-12">
                <div class="mb-3">
                    <label class="mb-1" for=""><i class="ti ti-user"></i> {{ __('Khách hàng') }} <span
                            class="text-danger">*</span></label>
                    <div class="fs-4 text-warning mb-2">
                        <i class="ti ti-info-circle me-1"></i>
                        {{ __('Nếu không chọn cụ thể đối tượng nào bên dưới, thông báo sẽ được gửi tới tất cả đối tượng thuộc loại đã chọn.') }}
                    </div>
                    <x-select name="customer_id[]" class="select2-bs5-ajax" :data-url="route('admin.search.select.customer')" id="customer_id" multiple>
                    </x-select>
                </div>
            </div>
            <div style="display: none" id="notification-employee-select" class="col-12">
                <div class="mb-3">
                    <label class="mb-1" for=""><i class="ti ti-user"></i> {{ __('Nhân viên') }} <span
                            class="text-danger">*</span></label>
                    <div class="fs-4 text-warning mb-2">
                        <i class="ti ti-info-circle me-1"></i>
                        {{ __('Nếu không chọn cụ thể đối tượng nào bên dưới, thông báo sẽ được gửi tới tất cả đối tượng thuộc loại đã chọn.') }}
                    </div>
                    <x-select name="employee_id[]" class="select2-bs5-ajax" :data-url="route('admin.search.select.employee')" id="employee_id" multiple>
                    </x-select>
                </div>
            </div>
            <div class="col-12">
                <div class="mb-3">
                    <label for=""><i class="ti ti-pencil"></i> {{ __('Tiêu đề') }} <span
                            class="text-danger">*</span></label>
                    <x-input name="title" :value="old('title')" :placeholder="__('Tiêu đề')" />
                </div>
            </div>
            <div class="col-12">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-message"></i>
                        {{ __('Mô tả ngắn') }} <span class="text-danger">*</span></label>
                    <textarea name="short_message" class="form-control">
                     {{ old('short_message') }}
                 </textarea>
                </div>
            </div>
            <div class="col-12">
                <div class="mb-3">
                    <label class="control-label"><i class="ti ti-message"></i>
                        {{ __('Nội dung thông báo') }} <span class="text-danger">*</span></label>
                    <textarea name="message" class="ckeditor visually-hidden">
                     {{ old('message') }}
                    </textarea>
                </div>
            </div>
        </div>
    </div>
</div>
