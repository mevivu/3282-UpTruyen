@extends('admin.layouts.master')

@push('libs-css')
@endpush

@push('custom-css')
@endpush

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-form :action="route('admin.employee_evaluation_criteria.update')" type="put" :validate="true">
                <x-input type="hidden" name="id" :value="$instance->id" />
                <div class="row justify-content-center">
                    @include('admin.employee_evaluation_criteria.forms.edit-left')
                    @include('admin.employee_evaluation_criteria.forms.edit-right')
                </div>
            </x-form>
        </div>
    </div>
@endsection

@push('libs-js')
@endpush

@push('custom-js')
@endpush
