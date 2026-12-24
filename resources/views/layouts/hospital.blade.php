
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hospital Portal | VaxCare')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    @stack('styles')
</head>
<body>

    <div class="hospital-layout">

        {{-- Mobile Menu Toggle --}}
        <button type="button"
                class="hospital-mobile-toggle"
                id="hospitalMobileToggle"
                aria-label="Open navigation"
                aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>

        @include('layouts.hospital-sidebar')

        {{-- Mobile Sidebar Overlay --}}
        <div class="hospital-sidebar-overlay"
             id="hospitalSidebarOverlay"></div>

        <main class="hospital-main-content">
            @yield('content')
        </main>

    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    {{-- Hospital Mobile Sidebar --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.getElementById('hospitalMobileToggle');
            const sidebar = document.querySelector('.hospital-sidebar');
            const overlay = document.getElementById('hospitalSidebarOverlay');

            if (!toggle || !sidebar || !overlay) return;

            function openSidebar() {
                sidebar.classList.add('mobile-sidebar-open');
                overlay.classList.add('active');
                toggle.setAttribute('aria-expanded', 'true');
                toggle.innerHTML = '<i class="bi bi-x-lg"></i>';
                document.body.classList.add('hospital-menu-open');
            }

            function closeSidebar() {
                sidebar.classList.remove('mobile-sidebar-open');
                overlay.classList.remove('active');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.innerHTML = '<i class="bi bi-list"></i>';
                document.body.classList.remove('hospital-menu-open');
            }

            toggle.addEventListener('click', function () {
                if (sidebar.classList.contains('mobile-sidebar-open')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });

            overlay.addEventListener('click', closeSidebar);

            sidebar.querySelectorAll('.sidebar-nav a, .sidebar-edit-profile')
                .forEach(function (link) {
                    link.addEventListener('click', closeSidebar);
                });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeSidebar();
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 768) closeSidebar();
            });
        });
    </script>

    @stack('scripts')

</body>
</html>
