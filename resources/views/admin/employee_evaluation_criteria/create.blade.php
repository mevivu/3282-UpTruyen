@extends('admin.layouts.master')

@push('libs-css')
@endpush

@push('custom-css')
@endpush

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-form :action="route('admin.employee_evaluation_criteria.store')" type="post" :validate="true">
                <div class="row justify-content-center">
                    @include('admin.employee_evaluation_criteria.forms.create-left')
                    @include('admin.employee_evaluation_criteria.forms.create-right')
                </div>
            </x-form>
        </div>
    </div>
@endsection

@push('libs-js')
@endpush

@push('custom-js')
@endpush
