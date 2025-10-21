<link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}">
<style>
    .btn-default-cms {
        background: linear-gradient(135deg,
                {{ $settings->firstWhere('setting_key', 'left_sidebar_bg_color_1')->plain_value }},
                {{ $settings->firstWhere('setting_key', 'left_sidebar_bg_color_2')->plain_value }});
        color: #ffffff;
    }

    .btn-default-cms:hover {
        color: #ffffff;
    }

    .page-wrapper {
        background-color: {{ $settings->firstWhere('setting_key', 'bg_color')->plain_value }};
    }

    .icon-bell {
        font-size: 1.5em;
        right: -3em;
        color: {{ $settings->firstWhere('setting_key', 'top_sidebar_text_color')->plain_value }};
        transition: color 0.3s ease;
    }

    .icon-bell:hover {
        color: #ff4d4d;
    }

    #header {
        background: linear-gradient(135deg,
                {{ $settings->firstWhere('setting_key', 'top_sidebar_bg_color_1')->plain_value }},
                {{ $settings->firstWhere('setting_key', 'top_sidebar_bg_color_2')->plain_value }});
        color: {{ $settings->firstWhere('setting_key', 'top_sidebar_text_color')->plain_value }};
    }

    .fancy-breadcrumb {
        width: 100%;
    }

    .breadcrumb-list {
        display: flex;
        flex-wrap: wrap;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .breadcrumb-item {
        position: relative;
        display: flex;
        align-items: center;
    }

    .breadcrumb-item:not(:last-child)::after {
        content: '→';
        margin: 0 0.5rem;
        color: black;
        animation: fadeIn 0.5s ease-in;
    }

    .breadcrumb-link {
        display: flex;
        align-items: center;
        padding: 0.5rem 1rem;
        text-decoration: none;
        color: {{ $settings->firstWhere('setting_key', 'breadcrumbs_text_color')->plain_value }};
        background: linear-gradient(135deg,
                {{ $settings->firstWhere('setting_key', 'breadcrumbs_bg_color_1')->plain_value }},
                {{ $settings->firstWhere('setting_key', 'breadcrumbs_bg_color_2')->plain_value }});
        border-radius: 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .breadcrumb-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .breadcrumb-icon {
        margin-right: 0.5rem;
        font-size: 1.1em;
    }

    .breadcrumb-text {
        font-weight: 500;
    }

    .breadcrumb-item.active .breadcrumb-link {
        pointer-events: none;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateX(-10px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .breadcrumb-item {
        animation: slideIn 0.5s ease-out forwards;
        opacity: 0;
    }

    .breadcrumb-item:nth-child(1) {
        animation-delay: 0.1s;
    }

    .breadcrumb-item:nth-child(2) {
        animation-delay: 0.2s;
    }

    .breadcrumb-item:nth-child(3) {
        animation-delay: 0.3s;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Mobile Overlay */
    .mobile-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1040;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .mobile-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    #searchMenuInput {
        background-color: #fff;
        border-radius: 5px;
        border: 1px solid #ccc;
        padding: 10px;
        color: black;
    }

    /* Navbar */
    .navbar-vertical {
        background: linear-gradient(135deg,
                {{ $settings->firstWhere('setting_key', 'left_sidebar_bg_color_1')->plain_value }},
                {{ $settings->firstWhere('setting_key', 'left_sidebar_bg_color_2')->plain_value }});
        color: #fff;
        transition: all 0.3s ease;
        position: fixed;
        top: 0;
        left: 0;
        width: 280px;
        height: 100vh;
        z-index: 1050;
        overflow-y: auto;
    }

    /* Desktop behavior */
    @media (min-width: 1200px) {

        /* Tăng kích thước sidebar */
        .navbar-vertical.navbar-expand-xl,
        .navbar-vertical.navbar-expand-lg {
            width: 17rem !important;
        }

        .navbar-expand-lg.navbar-vertical~.navbar,
        .navbar-expand-lg.navbar-vertical~.page-wrapper,
        .navbar-expand-xl.navbar-vertical~.navbar,
        .navbar-expand-xl.navbar-vertical~.page-wrapper {
            margin-left: 17rem !important;
        }

        .navbar-vertical {
            position: relative;
            transform: translateX(0);
        }

        .navbar-vertical.sidebar-collapsed {
            width: 0 !important;
            overflow: hidden;
        }

        .navbar-vertical.sidebar-collapsed .navbar-collapse {
            display: none;
        }
    }

    /* Mobile and Tablet behavior */
    @media (max-width: 1199px) {
        .navbar-vertical {
            transform: translateX(-100%);
        }

        .navbar-vertical.show {
            transform: translateX(0);
        }

        /* Hide logo on mobile/tablet */
        .navbar-brand {
            display: none !important;
        }

        /* Adjust sidebar content padding */
        .navbar-vertical .container-fluid {
            padding-top: 1rem;
        }

        /* Hide desktop toggle button */
        .sidebar-toggle-btn {
            display: none !important;
        }
    }

    /* Mobile toggle button */
    .mobile-toggle-btn {
        display: none;
        z-index: 1060;
        background: linear-gradient(135deg,
                {{ $settings->firstWhere('setting_key', 'left_sidebar_bg_color_1')->plain_value }},
                {{ $settings->firstWhere('setting_key', 'left_sidebar_bg_color_2')->plain_value }});
        border: none;
        border-radius: 8px;
        padding: 0.75rem;
        color: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .mobile-toggle-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    @media (max-width: 1199px) {
        .mobile-toggle-btn {
            display: block;
        }
    }

    .navbar-vertical.navbar-expand-lg .navbar-collapse .dropdown-menu .dropdown-item.active,
    .navbar-vertical.navbar-expand-lg .navbar-collapse .nav-link.active {
        background: {{ $settings->firstWhere('setting_key', 'left_sidebar_selected_color')->plain_value }} !important;
    }

    .navbar-vertical.navbar-expand-lg .navbar-collapse .dropdown-menu .dropdown-item.active .nav-link-title,
    .navbar-vertical.navbar-expand-lg .navbar-collapse .dropdown-menu .dropdown-item.active .nav-link-icon,
    .navbar-vertical.navbar-expand-lg .navbar-collapse .nav-link.active .nav-link-title,
    .navbar-vertical.navbar-expand-lg .navbar-collapse .nav-link.active .nav-link-icon {
        color: {{ $settings->firstWhere('setting_key', 'left_sidebar_selected_text_color')->plain_value }} !important;
    }

    .navbar-brand img {
        transition: transform 0.3s ease;
    }

    /* Collapse sidebar on smaller screens */
    .navbar-collapse.collapse {
        transition: all 0.3s ease;
        animation: collapseExpand 0.3s ease-in-out;
    }

    @keyframes collapseExpand {
        0% {
            transform: translateX(-100%);
        }

        100% {
            transform: translateX(0);
        }
    }

    /* Nav items */
    .navbar-nav .nav-item {
        border-radius: 8px;
        transition: background-color 0.3s ease, color 0.3s ease;
        display: flex;
    }

    /* Nav link icon */
    .nav-link-icon {
        margin-right: 10px;
        margin-bottom: 5px;
        font-size: 1.4em;
        color: {{ $settings->firstWhere('setting_key', 'left_sidebar_text_color')->plain_value }};
        transition: transform 0.3s ease, color 0.3s ease;
    }

    /* Nav link title */
    .nav-link-title {
        font-size: 0.8rem;
        font-weight: 500;
        color: {{ $settings->firstWhere('setting_key', 'left_sidebar_text_color')->plain_value }};
        transition: color 0.3s ease;
    }

    /* Hover effects */
    .navbar-nav .nav-item:hover {
        background-color: rgba(255, 255, 255, 0.2);
    }

    .navbar-nav .nav-item:hover .nav-link-title,
    .navbar-nav .nav-item:hover .nav-link-icon {
        color: #cbd5e1;
    }

    .dropdown-menu {
        background: rgba(0, 0, 0, 0.5);
        border: none;
        animation: fadeIn 0.3s ease;
        transform-origin: top center;
    }

    /* Submenu items */
    .dropdown-item {
        color: #fff;
        transition: color 0.3s ease;
    }

    .dropdown-item:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: #c4b5fd;
    }

    /* Desktop Toggle Sidebar */
    .sidebar-toggle-btn {
        position: fixed;
        top: 50%;
        transform: translateY(-800%) rotate(-90deg);
        left: 13.6rem;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg,
                {{ $settings->firstWhere('setting_key', 'left_sidebar_bg_color_1')->plain_value }},
                {{ $settings->firstWhere('setting_key', 'left_sidebar_bg_color_2')->plain_value }});
        color: white;
        border: none;
        cursor: pointer;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1050;
        transition: all 0.3s;
    }

    .sidebar-toggle-btn:hover {
        background-color: #495057;
    }

    .sidebar-toggle-btn .arrow-icon {
        font-size: 16px;
        transition: transform 0.3s;
    }

    .sidebar-collapsed .sidebar-toggle-btn .arrow-icon {
        transform: rotate(180deg);
    }

    .arrow-icon {
        transition: transform 0.3s ease;
    }

    .arrow-left {
        transform: rotate(60deg);
    }

    .arrow-right {
        transform: rotate(-120deg);
    }

    /* Responsive cho tablet trở xuống */
    @media (max-width: 992px) {
        .fancy-breadcrumb .breadcrumb-list {
            flex-direction: column;
            align-items: flex-start;
        }

        .fancy-breadcrumb .breadcrumb-item {
            margin-right: 0;
            margin-bottom: 0.5rem;
        }

        .fancy-breadcrumb .breadcrumb-item:not(:last-child)::after {
            display: none;
        }

        .fancy-breadcrumb .breadcrumb-link,
        .fancy-breadcrumb .breadcrumb-item.active .breadcrumb-link {
            padding: 0.25rem 0.5rem;
            background-color: #f3f4f6;
            border-radius: 0.25rem;
        }

        .fancy-breadcrumb .breadcrumb-link:hover {
            background-color: #e5e7eb;
        }
    }
</style>

<!-- Mobile Overlay -->
<div class="mobile-overlay" id="mobileOverlay"></div>

<aside class="navbar navbar-vertical navbar-expand-lg navbar-dark bg-dark" id="sidebar">
    <div class="container-fluid">
        <h1 class="navbar-brand navbar-brand-autodark">
            <x-link :href="route('admin.dashboard')">
                <img style="min-height: 160px"
                    src="{{ asset($settings->firstWhere('setting_key', 'site_logo')->plain_value) }}" alt="Tabler"
                    class="navbar-brand-image p-2">
            </x-link>
        </h1>
        <div class="p-3 d-lg-block d-none">
            <x-input type="text" class="form-control" id="searchMenuInput" :placeholder="__('search')" />
        </div>
        <div class="navbar-collapse collapse show mb-5" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                @foreach ($menu as $item)
                    @if (auth('admin')->user()->checkPermissions($item['permissions']) || in_array('mevivuDev', $item['permissions']))
                        <li @class(['nav-item', 'dropdown' => count($item['sub']) > 0])>
                            <x-admin-item-link-sidebar-left class="nav-link" :href="$routeName($item['routeName'], $item['param'] ?? [])" :dropdown="count($item['sub']) > 0 ? true : false">
                                <span class="nav-link-icon d-lg-inline-block">
                                    {!! __($item['icon']) !!}
                                </span>
                                <span class="nav-link-title">
                                    {{ __($item['title']) }}
                                </span>
                            </x-admin-item-link-sidebar-left>
                            @if (count($item['sub']))
                                <div class="dropdown-menu">
                                    <div class="dropdown-menu-columns">
                                        <div class="dropdown-menu-column">
                                            @foreach ($item['sub'] as $subItem)
                                                @if (auth('admin')->user()->checkPermissions($subItem['permissions']) || in_array('mevivuDev', $subItem['permissions']))
                                                    <x-admin-item-link-sidebar-left class="dropdown-item"
                                                        :href="$routeName(
                                                            $subItem['routeName'],
                                                            $subItem['param'] ?? [],
                                                        )">
                                                        <span class="nav-link-icon d-lg-inline-block">
                                                            {!! __($subItem['icon']) !!}
                                                        </span>
                                                        <span class="nav-link-title">
                                                            {{ __($subItem['title']) }}
                                                        </span>
                                                    </x-admin-item-link-sidebar-left>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</aside>

@push('custom-js')
    <script>
        $(document).ready(function() {
            $('#searchMenuInput').on('keyup', function() {
                const value = $(this).val().toLowerCase();
                $("#sidebar-menu ul.navbar-nav > li").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
@endpush

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const mobileToggleBtn = document.getElementById('mobileToggleBtn');
        const layout = document.querySelector('.layout');

        let sidebarRemoved = false;
        let sidebarCache = null;

        // Mobile toggle functionality
        function toggleMobileSidebar() {
            if (window.innerWidth < 1200) {
                sidebar.classList.toggle('show');
                mobileOverlay.classList.toggle('show');
            }
        }

        // Event listeners
        mobileToggleBtn.addEventListener('click', toggleMobileSidebar);
        mobileOverlay.addEventListener('click', toggleMobileSidebar);

        // Close mobile sidebar when clicking on menu items
        sidebar.addEventListener('click', function(e) {
            if (window.innerWidth < 1200 && e.target.closest('.nav-link')) {
                // Only close if it's not a dropdown toggle
                if (!e.target.closest('.dropdown')) {
                    sidebar.classList.remove('show');
                    mobileOverlay.classList.remove('show');
                }
            }
        });
    });
</script>
