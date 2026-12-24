
<header class="site-header" id="siteHeader">
    <div class="container nav">

        <a href="{{ url('/') }}" class="brand" aria-label="VaxCare home">
            <svg class="brand-icon" viewBox="0 0 32 32" aria-hidden="true">
                <rect width="32" height="32" rx="9" fill="#2563eb"/>
                <path d="M16 6.5 8.5 9.3v6c0 4.6 3.1 8.1 7.5 10.2 4.4-2.1 7.5-5.6 7.5-10.2v-6L16 6.5Z" fill="#fff"/>
                <path d="M16 11.5v7M12.5 15h7" stroke="#2563eb" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
            <span>VaxCare</span>
        </a>

        <button class="nav-toggle" id="navToggle"
                aria-expanded="false"
                aria-controls="navMenu"
                aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>

        <nav class="nav-menu" id="navMenu" aria-label="Main">
            <ul class="nav-links">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('services') }}">Services</a></li>
                <li><a href="{{ url('/#contact') }}">Contact</a></li>
            </ul>

            <div class="nav-actions">
                <a href="{{ route('login') }}" class="btn btn-secondary">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
            </div>
        </nav>

    </div>
</header>
