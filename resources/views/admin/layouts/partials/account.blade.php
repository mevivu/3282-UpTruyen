<div class="nav-item dropdown">
    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
        <span class="avatar avatar-sm"
            style="background-image: url({{ auth('admin')->user()->avatar != null ? asset(auth('admin')->user()->avatar) : asset('userfiles/1/images/VIET-TDRIVERLOGO.png') }})"></span>
        <div class="d-none d-xl-block ps-2">
            <div>{{ auth('admin')->user()->fullname }}</div>
            <div class="mt-1 small text-muted"></div>
        </div>
    </a>
    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
        @if (auth('admin')->user()->hasPermissionTo('editPersonalInfo'))
            <a href="{{ route('admin.profile.index') }}" class="dropdown-item">{{ __('profile') }}</a>
        @endif
        <a href="{{ route('admin.password.index') }}" class="dropdown-item">{{ __('change_password') }}</a>
        <div class="dropdown-divider"></div>
        <a href="#" class="dropdown-item" data-bs-toggle="modal"
            data-bs-target="#modalLogout">{{ __('logout') }}</a>
    </div>
</div>
