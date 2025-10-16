@extends('admin.layouts.master')
@push('libs-css')
@endpush
@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-form id="formMaterialTransaction" :action="route('admin.material_transaction.update')" type="put" :validate="true">
                <input type="hidden" name="id" value="{{ $instance->id }}">
                <div class="row justify-content-center">
                    @include('admin.material_transaction.forms.edit-left')
                    @include('admin.material_transaction.forms.edit-right')
                </div>
            </x-form>
        </div>
    </div>
    @include('admin.material_transaction.partials.modal-add-materials')
@endsection

@push('libs-js')
    <script src="{{ asset('/public/libs/jquery-throttle-debounce/jquery.ba-throttle-debounce.min.js') }}"></script>
@endpush

@push('custom-js')
    @include('admin.material_transaction.scripts.scripts')
@endpush
