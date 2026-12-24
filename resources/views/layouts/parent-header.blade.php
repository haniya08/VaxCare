
<header class="navbar admin-navbar parent-navbar">
    @php($parent = auth()->user()->parents)
    <div class="container-fluid px-3 px-lg-4">

        <!-- Responsive Sidebar Toggle -->
        <button
            class="sidebar-toggle"
            type="button"
            data-sidebar-toggle
            aria-controls="adminSidebar"
            aria-expanded="true"
            aria-label="Toggle sidebar"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Portal Identification -->
        <div class="parent-header-title ms-3">
            <span class="parent-header-heading">Parent Portal</span>
            <span class="parent-header-subtitle">Vaccination Management</span>
        </div>

        <!-- Parent Profile -->
        <div class="parent-header-profile ms-auto">

            <div class="parent-header-avatar">
                @if($parent?->profile_image)
                    <img
                        src="{{ asset('storage/' . $parent->profile_image) }}"
                        alt="{{ auth()->user()->name ?? 'Parent' }} profile photograph"
                        class="parent-sidebar-avatar-img"
                    >
                @else
                    {{ strtoupper(substr(auth()->user()->name ?? 'PA', 0, 2)) }}
                @endif
            </div>

            <div class="parent-header-user">
                <span class="parent-header-name">
                    {{ auth()->user()->name ?? 'Parent' }}
                </span>
            </div>

        </div>

    </div>
</header>
