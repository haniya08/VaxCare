<nav class="navbar admin-navbar admin-portal-navbar">
    <div class="container-fluid px-3 px-lg-4">
        <button class="sidebar-toggle" type="button"
                data-sidebar-toggle aria-controls="adminSidebar"
                aria-expanded="true" aria-label="Toggle sidebar">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="admin-header-account ms-auto">
            <div class="admin-header-avatar">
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
            <span class="admin-header-name">{{ auth()->user()->name ?? 'Administrator' }}</span>
        </div>
    </div>
</nav>