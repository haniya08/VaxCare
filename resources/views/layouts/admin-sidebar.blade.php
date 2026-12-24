<aside class="admin-sidebar">

    <!-- Brand Header -->
    <div class="sidebar-header">
        <a href="{{ url('/admin/dashboard') }}" class="brand-mark">
            <span class="brand-icon">
                <i class="bi bi-grid-1x2-fill"></i>
            </span>

            <span class="brand-copy">
                <span class="brand-title">VaxCare</span>
                <span class="brand-subtitle">Admin Portal</span>
            </span>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">

        <a href="{{ url('/admin/dashboard') }}"
           class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
            <span class="nav-text">Dashboard</span>
        </a>

        <a href="{{ url('/admin/appointments') }}"
           class="nav-link {{ request()->is('admin/appointments*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-calendar-check"></i></span>
            <span class="nav-text">Appointment Requests</span>
        </a>

        <a href="{{ url('/admin/parents') }}"
           class="nav-link {{ request()->is('admin/parents*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-people"></i></span>
            <span class="nav-text">Parents</span>
        </a>

        <a href="{{ url('/admin/children') }}"
           class="nav-link {{ request()->is('admin/children*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-person-hearts"></i></span>
            <span class="nav-text">Children</span>
        </a>

        <a href="{{ url('/admin/hospitals') }}"
           class="nav-link {{ request()->is('admin/hospitals*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-hospital"></i></span>
            <span class="nav-text">Hospitals</span>
        </a>

        <a href="{{ url('/admin/vaccination-records') }}"
           class="nav-link {{ request()->is('admin/vaccination-records*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-shield-check"></i></span>
            <span class="nav-text">Vaccination Records</span>
        </a>

    </nav>

    <!-- Profile -->
    <div class="sidebar-user">

        <div class="sidebar-user-avatar">
            @if(auth()->user()->profile_image)
                <img
                    src="{{ asset('storage/' . auth()->user()->profile_image) }}"
                    alt="{{ auth()->user()->name }} profile photograph"
                    class="admin-avatar-image"
                >
            @else
                {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
            @endif
        </div>

        <div class="sidebar-user-name">
            {{ auth()->user()->name ?? 'Administrator' }}
        </div>

        <div class="sidebar-user-role">Active Workspace</div>

        <a href="{{ route('admin.profile.edit') }}" class="sidebar-edit-profile {{ request()->is('admin/profile') ? 'active' : '' }}">
            <i class="bi bi-pencil-square"></i>
            Edit Profile
        </a>

    </div>

    <!-- Footer -->
    <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span class="sidebar-footer-text">VaxCare Admin Portal</span>
    </div>

    <form action="{{ url('/logout') }}" method="POST" class="sidebar-logout-form">
        @csrf
        <button type="submit" class="sidebar-logout-button">
            <i class="bi bi-box-arrow-left"></i>
            <span class="sidebar-footer-text">Logout</span>
        </button>
    </form>

</aside>
