
<aside class="admin-sidebar hospital-sidebar">

    <!-- Brand Header -->
    <div class="sidebar-header">
        <a href="{{ url('/hospital/dashboard') }}" class="brand-mark">
            <span class="brand-icon">
                <i class="bi bi-grid-1x2-fill"></i>
            </span>

            <span class="brand-copy">
                <span class="brand-title">VaxCare</span>
                <span class="brand-subtitle">Hospital Portal</span>
            </span>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">

        <a href="{{ url('/hospital/dashboard') }}"
           class="nav-link {{ request()->is('hospital/dashboard') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
            <span class="nav-text">Dashboard</span>
        </a>

        <a href="{{ url('/hospital/patients') }}"
           class="nav-link {{ request()->is('hospital/patients*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-people"></i></span>
            <span class="nav-text">Patient Records</span>
        </a>

        <a href="{{ url('/hospital/vaccination-records') }}"
           class="nav-link {{ request()->is('hospital/vaccination-records*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-shield-check"></i></span>
            <span class="nav-text">Vaccination Records</span>
        </a>

        <a href="{{ url('/hospital/appointments') }}"
           class="nav-link {{ request()->is('hospital/appointments*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-calendar-event"></i></span>
            <span class="nav-text">Appointments</span>
        </a>

    </nav>

    <!-- Hospital Profile -->
    <div class="sidebar-user">

      <div class="sidebar-user-avatar">
    @if(!empty($hospital->profile_image))
        <img
            src="{{ asset('storage/' . $hospital->profile_image) }}"
            alt="Hospital Profile"
            class="hospital-sidebar-avatar-img"
        >
    @else
        {{ strtoupper(substr(auth()->user()->name ?? 'HO', 0, 2)) }}
    @endif
</div>

        <div class="sidebar-user-name">
            {{ auth()->user()->name ?? 'Hospital User' }}
        </div>

        <div class="sidebar-user-role">Active Workspace</div>

        <a href="{{ url('/hospital/profile') }}" class="sidebar-edit-profile">
            <i class="bi bi-pencil-square"></i>
            Edit Profile
        </a>

    </div>

    <!-- Footer -->
    <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span class="sidebar-footer-text">VaxCare Hospital Portal</span>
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
