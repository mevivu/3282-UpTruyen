@extends('admin.layouts.master')
@push('libs-css')
@endpush
@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-form :action="route('admin.material.update')" type="put" :validate="true">
                <input type="hidden" name="id" value="{{ $instance->id }}">
                <div class="row justify-content-center">
                    @include('admin.material.forms.edit-left')
                    @include('admin.material.forms.edit-right')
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
