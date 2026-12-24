
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="VaxCare Parent Portal">

    <title>@yield('title', 'Parent Portal | VaxCare')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    @stack('styles')
</head>

<body>

<div class="admin-shell">

    <div class="sidebar-backdrop" data-sidebar-close></div>

    @include('layouts.parent-sidebar')

    <div class="admin-main">

        @include('layouts.parent-header')

        <main class="dashboard-content">
            @yield('content')
        </main>

        <footer class="admin-footer">
            <div class="container-fluid px-3 px-lg-4">
                <span>© 2026 VaxCare. All rights reserved.</span>
                <span>Parent Portal • Vaccination Management System</span>
            </div>
        </footer>

    </div>

</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

@stack('scripts')

</body>
</html>
