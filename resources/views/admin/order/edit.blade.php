@extends('admin.layouts.master')
@push('libs-css')
    <link rel="stylesheet" href="{{ asset('/public/libs/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/public/libs/select2/dist/css/select2-bootstrap-5-theme.min.css') }}">
@endpush
@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-form id="formOrder" :action="route('admin.order.update')" type="put" :validate="true">
                <input type="hidden" name="id" value="{{ $instance->id }}" />
                <div class="row justify-content-center">
                    @include('admin.order.forms.edit-left')
                    @include('admin.order.forms.edit-right')
                </div>
            </x-form>
        </div>
    </div>
@endsection

@push('libs-js')
    @include('ckfinder::setup')
    <script src="{{ asset('/public/libs/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('/public/libs/select2/dist/js/select2.min.js') }}"></script>
@endpush

@push('custom-js')
    @include('admin.order.script.script')
@endpush

<!-- Assign Order Modal (moved here to avoid nesting inside x-form) -->
<div class="modal fade" id="assignOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Phân công đơn hàng') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <x-form id="assignOrderForm" :action="route('admin.order_task.store')" type="post" :validate="true">
                    <x-input type="hidden" name="order_id" :value="$instance->id" />

                    <div class="mb-3">
                        <label class="form-label"><i
                                class="ti ti-building-store me-1"></i>{{ __('Bộ phận được phân công') }}</label>
                        <x-select name="role_name" id="assign_role_name" :required="true">
                            <x-select-option value="business" :title="__('Kinh doanh')" />
                            <x-select-option value="production" :title="__('Sản xuất')" />
                            <x-select-option value="procurement" :title="__('Thu mua')" />
                            <x-select-option value="accounting" :title="__('Kế toán')" />
                            <x-select-option value="rd" :title="__('R&D')" />
                            <x-select-option value="hr" :title="__('Nhân sự')" />
                        </x-select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i
                                class="ti ti-text-caption me-1"></i>{{ __('Tiêu đề công việc') }}</label>
                        <x-input name="title" id="assign_title" placeholder="{{ __('Nhập tiêu đề...') }}"
                            :required="true" />
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i
                                class="ti ti-file-text me-1"></i>{{ __('Nội dung công việc') }}</label>
                        <textarea name="content" id="assign_content" class="ckeditor visually-hidden" rows="6"></textarea>
                    </div>
                </x-form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Đóng') }}</button>
                <button type="submit" form="assignOrderForm"
                    class="btn btn-primary">{{ __('Gửi phân công') }}</button>
            </div>
        </div>
    </div>
</div>
