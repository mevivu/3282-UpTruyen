@extends('admin.layouts.master')
@push('libs-css')
@endpush
@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-form :action="route('admin.order_task.update')" type="put" :validate="true">
                <input type="hidden" name="id" value="{{ $instance->id }}" />
                <div class="row justify-content-center">
                    @include('admin.order_task.forms.edit-left')
                    @include('admin.order_task.forms.edit-right')
                </div>
            </x-form>
        </div>
    </div>
@endsection

@push('libs-js')
@endpush

@push('custom-js')
    <script src="{{ asset('/public/libs/ckeditor/ckeditor.js') }}"></script>
@endpush
