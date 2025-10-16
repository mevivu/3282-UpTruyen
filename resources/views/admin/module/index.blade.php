@extends('admin.layouts.master')

@push('libs-css')
@endpush

@section('content')
    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-header justify-content-between">
                    <h2 class="mb-0">{{ __('Danh sách Module') }}</h2>
                    <x-link :href="route('admin.module.create')" class="btn btn-default-cms"><i
                            class="ti ti-plus"></i>{{ __('Thêm Module') }}</x-link>
                </div>
                <div class="card-body">
                    <p>Đây là phần dành cho Dev. Một Module là một nhóm các Quyền cho chức năng ( Permission ). Ví dụ một
                        Module cơ bản thường gặp gồm có 4 Permission: Xem, Thêm, Xóa, Sửa.</p>
                    <div class="table-responsive position-relative">
                        <x-admin.partials.toggle-column-datatable />
                        {{ $dataTable->table(['class' => 'table table-bordered', 'style' => 'min-width: 900px;'], true) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('libs-js')
    <!-- button in datatable -->
    <script src="{{ asset('/public/vendor/datatables/buttons.server-side.js') }}"></script>
@endpush

@push('custom-js')
    {{ $dataTable->scripts() }}

    @include('admin.scripts.datatable-toggle-columns', [
        'id_table' => $dataTable->getTableAttribute('id'),
    ])
@endpush
