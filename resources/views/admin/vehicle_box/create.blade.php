@extends('admin.layouts.master')

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-form :action="route('admin.vehicle_box.store')" type="post" :validate="true">
                <x-input type="hidden" name="vehicle_id" :value="$vehicle->id" />
                <div class="row justify-content-center">
                    @include('admin.vehicle_box.forms.create-left')
                    @include('admin.vehicle_box.forms.create-right')
                </div>
            </x-form>
        </div>
    </div>
@endsection
