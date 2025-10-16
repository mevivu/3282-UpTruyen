@extends('admin.layouts.master')
@push('libs-css')
@endpush
@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-form id="formMaterialTransaction" :action="route('admin.material_transaction.store')" type="post" :validate="true">
                <div class="row justify-content-center">
                    @include('admin.material_transaction.forms.create-left')
                    @include('admin.material_transaction.forms.create-right')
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
