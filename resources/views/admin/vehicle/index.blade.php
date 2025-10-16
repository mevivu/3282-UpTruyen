@extends('admin.layouts.master')

@push('libs-css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@beta/swiper-bundle.min.css" />
@endpush

@push('custom-css')
    @include('admin.vehicle.styles.styles')
    @include('admin.vehicle.styles.gallery')
@endpush

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-header justify-content-between">
                    <h2 class="mb-0">@lang('Danh sách Xe')</h2>
                    <x-link :href="route('admin.vehicle.create')" class="btn btn-default-cms">
                        <i class="ti ti-plus"></i>
                        <span class="ms-1">{{ __('add') }}</span>
                    </x-link>
                </div>
                <div class="card-body">
                    <div class="table-responsive position-relative">
                        <x-admin.partials.toggle-column-datatable />
                        {{ $dataTable->table(['class' => 'table table-bordered'], true) }}
                    </div>
                </div>
            </div>
        </div>
        <div id="image-modal">
            <img src="" alt="Full Image">
        </div>
    </div>
@endsection

@push('libs-js')
    <!-- button in datatable -->
    <script src="{{ asset('/public/vendor/datatables/buttons.server-side.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@beta/swiper-bundle.min.js"></script>
@endpush

@push('custom-js')
    {{ $dataTable->scripts() }}

    @include('admin.scripts.datatable-toggle-columns', [
        'id_table' => $dataTable->getTableAttribute('id'),
    ])
    @include('admin.vehicle.scripts.gallery')
@endpush
