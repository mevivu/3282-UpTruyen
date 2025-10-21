<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('user.layouts.head')
</head>

<body>
    @include('user.layouts.sidebar-top')
    @yield('content')
    <button class="back-to-top btn btn-primary justify-content-center align-items-center" id="back-to-top"><i
            class="fas fa-chevron-up"></i></button>
    @include('user.layouts.footer')
    @include('user.layouts.scripts')
    @include('libs.all-in-one-flatpickr')
    <x-alert />
</body>

</html>
