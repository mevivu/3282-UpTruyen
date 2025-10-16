@extends('admin.layouts.master')

@push('libs-css')
@endpush
@push('custom-css')
    <style>
        .wrap-loop-input .add-image-ckfinder {
            max-width: 300px;
            display: block;
        }
    </style>
@endpush
@section('content')
    <div class="page-body">
        <div class="container-xl">
            <x-form :action="route('admin.setting.update')" type="put" :validate="true">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-9">
                        <div class="row">
                            @foreach ($setting_groups as $key => $settings)
                                <div class="col-12 col-md-6">
                                    @include('admin.settings.forms.edit-left', [
                                        'settings' => $settings,
                                        'title' => App\Enums\Setting\SettingGroup::getDescription($key),
                                    ])
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @include('admin.settings.forms.edit-right')
                </div>
            </x-form>
        </div>
    </div>
@endsection

@push('libs-js')
@endpush

@push('custom-js')
@endpush
