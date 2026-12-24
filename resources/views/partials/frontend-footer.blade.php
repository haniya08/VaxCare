<footer class="site-footer">
    <div class="container footer-grid">

        <div class="footer-brand">
            <a href="{{ url('/') }}" class="brand brand-light" aria-label="VaxCare home">
                <svg class="brand-icon" viewBox="0 0 32 32" aria-hidden="true">
                    <rect width="32" height="32" rx="9" fill="#2563eb"/>
                    <path d="M16 6.5 8.5 9.3v6c0 4.6 3.1 8.1 7.5 10.2 4.4-2.1 7.5-5.6 7.5-10.2v-6L16 6.5Z" fill="#fff"/>
                    <path d="M16 11.5v7M12.5 15h7" stroke="#2563eb" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
                <span>VaxCare</span>
            </a>

            <p>Making vaccination management simpler, more organized, and more accessible.</p>
        </div>

        <nav aria-label="Quick links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ url('/#contact') }}">Contact</a></li>
            </ul>
        </nav>

        <nav aria-label="Account links">
            <h4>Account Links</h4>
            <ul>
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('register') }}">Register</a></li>
            </ul>
        </nav>

    </div>

    <div class="container footer-bottom">
        <p>&copy; <span id="year">2026</span> VaxCare. All rights reserved.</p>
    </div>
</footer>