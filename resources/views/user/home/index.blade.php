@extends('user.layouts.master')

@push('libs-css')
    @include('user.home.styles.styles')
@endpush

@section('content')
    <main class="container my-4">
        @include('user.home.partials.featured')
        @include('user.home.partials.updated')
        @include('user.home.partials.completed')
        @include('user.home.partials.suggested')
    </main>
@endsection


@push('custom-js')
    @include('user.home.scripts.scripts')
@endpush