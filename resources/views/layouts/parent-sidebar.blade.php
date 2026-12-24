<aside class="admin-sidebar parent-sidebar" id="adminSidebar">
    @php($parent = auth()->user()->parents)

    <!-- Brand Header -->
    <div class="sidebar-header">
        <a href="{{ url('/parent/dashboard') }}" class="brand-mark">
            <span class="brand-icon">
                <i class="bi bi-grid-1x2-fill"></i>
            </span>

            <span class="brand-copy">
                <span class="brand-title">VaxCare</span>
                <span class="brand-subtitle">Parent Portal</span>
            </span>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">

        <a href="{{ url('/parent/dashboard') }}"
           class="nav-link {{ request()->is('parent/dashboard') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
            <span class="nav-text">Dashboard</span>
        </a>

        <a href="{{ url('/parent/appointments/create') }}"
           class="nav-link {{ request()->is('parent/appointments*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-calendar-plus"></i></span>
            <span class="nav-text">Request Appointment</span>
        </a>

        <a href="{{ url('/parent/dashboard') }}#children"
           class="nav-link">
            <span class="nav-icon"><i class="bi bi-people"></i></span>
            <span class="nav-text">My Children</span>
        </a>

        <a href="{{ url('/parent/dashboard') }}#vaccination-records"
           class="nav-link">
            <span class="nav-icon"><i class="bi bi-shield-check"></i></span>
            <span class="nav-text">Vaccination Records</span>
        </a>

    </nav>

    <!-- Parent Profile -->
    <div class="sidebar-user">

        <div class="sidebar-user-avatar">
            @if($parent?->profile_image)
                <img
                    src="{{ asset('storage/' . $parent->profile_image) }}"
                    alt="Parent Profile"
                    class="parent-sidebar-avatar-img"
                >
            @else
                {{ strtoupper(substr(auth()->user()->name ?? 'PA', 0, 2)) }}
            @endif
        </div>

        <div class="sidebar-user-name">
            {{ auth()->user()->name ?? 'Parent' }}
        </div>

        <div class="sidebar-user-role">Parent Account</div>

        <a href="{{ url('/parent/profile') }}" class="sidebar-edit-profile">
            <i class="bi bi-pencil-square"></i>
            Edit Profile
        </a>

    </div>

    <!-- Footer -->
    <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span class="sidebar-footer-text">VaxCare Parent Portal</span>
    </div>

    <!-- Logout -->
    <form action="{{ url('/logout') }}" method="POST" class="sidebar-logout-form">
        @csrf
        <button type="submit" class="sidebar-logout-button">
            <i class="bi bi-box-arrow-left"></i>
            <span class="sidebar-footer-text">Logout</span>
        </button>
    </form>

</aside>
