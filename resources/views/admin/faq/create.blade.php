@extends('admin.layouts.master')
@push('libs-css')
@endpush
@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-form :action="route('admin.faq.store')" type="post" :validate="true">
                <div class="row justify-content-center">
                    @include('admin.faq.forms.create-left')
                    @include('admin.faq.forms.create-right')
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
