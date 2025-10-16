@extends('admin.layouts.master')
@push('libs-css')
@endpush
@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-form :action="route('admin.material.store')" type="post" :validate="true">
                <div class="row justify-content-center">
                    @include('admin.material.forms.create-left')
                    @include('admin.material.forms.create-right')
                </div>
            </x-form>
        </div>
    </div>
@endsection

@push('libs-js')
    @include('ckfinder::setup')
@endpush

@push('custom-js')
@endpush
