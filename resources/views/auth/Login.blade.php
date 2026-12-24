<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="VaxCare authentication page">
  <title>Login | VaxCare</title>

 <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="auth-body">
  <main class="auth-page">
    <div class="auth-layout">

        <!-- LEFT: VAXCARE INFORMATION PANEL -->
        <section class="auth-info-panel">
            <a class="auth-brand" href="{{ url('/') }}">
                <span class="brand-icon">
                    <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>
                </span>
                <span>
                    <strong>VaxCare</strong>
                    <small>Vaccination Management System</small>
                </span>
            </a>

            <div class="auth-info-content">
                <span class="auth-info-eyebrow">YOUR HEALTHCARE, CONNECTED</span>

                <h1>Healthcare management, made simpler.</h1>

                <p>
                    A more organized way to manage vaccination information,
                    appointment requests, and healthcare coordination.
                </p>

                <div class="auth-benefits">
                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Manage vaccination records</span>
                    </div>
                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Simplify appointment requests</span>
                    </div>
                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Connect parents and hospitals</span>
                    </div>
                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Track appointment status</span>
                    </div>
                </div>
            </div>

            <div class="auth-info-bottom">
                Making vaccination management more accessible.
            </div>
        </section>


        <!-- RIGHT: LOGIN FORM -->
        <section class="auth-card">

            <div class="auth-form-heading">
                <p class="eyebrow mb-1">SECURE ACCESS</p>
                <h2 class="h3 mb-1">Welcome Back</h2>
                <p class="text-muted mb-0">Sign in to your VaxCare account.</p>
            </div>

            <form class="needs-validation" action="{{ url('/login') }}" method="POST">
                @csrf

                <!-- Actual role field retained for Laravel -->
                <div class="role-selection">
                    <div class="role-selection-heading">
                        <label class="form-label mb-0">Login as</label>
                        <span>Click a role to select</span>
                    </div>

                    <select
                        class="role-select-native"
                        id="role"
                        name="role"
                        required
                        aria-label="Login as"
                    >
                        <option value="">Select your role</option>
                        <option value="admin">Admin</option>
                        <option value="parent">Parent</option>
                        <option value="hospital">Hospital</option>
                    </select>

                    <div class="role-tiles">
                        <button type="button" class="role-tile" data-role-choice="admin">
                            <i class="bi bi-shield-lock"></i>
                            <span>Admin</span>
                        </button>

                        <button type="button" class="role-tile" data-role-choice="parent">
                            <i class="bi bi-people"></i>
                            <span>Parent</span>
                        </button>

                        <button type="button" class="role-tile" data-role-choice="hospital">
                            <i class="bi bi-hospital"></i>
                            <span>Hospital</span>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="loginEmail">Email address</label>
                    <input
                        class="form-control"
                        id="loginEmail"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label" for="loginPassword">Password</label>
                        <a class="small fw-semibold" href="forgot-password.html">Forgot?</a>
                    </div>

                    <input
                        class="form-control"
                        id="loginPassword"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                    >

                    <div class="invalid-feedback">
                        Password must be at least 8 characters.
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>

                <button class="btn btn-primary w-100" type="submit">
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                    Sign In
                </button>
            </form>

            <div class="auth-footer">
                <span id="registerText">Select a role to register.</span>
                <a href="{{ url('/register/parent') }}" id="registerLink" style="display:none;">
                    Register Now
                </a>
            </div>

        </section>
    </div>
</main>

  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>
 <script>
    const roleSelect = document.getElementById('role');
    const roleTiles = document.querySelectorAll('[data-role-choice]');
    const registerLink = document.getElementById('registerLink');
    const registerText = document.getElementById('registerText');
    const loginForm = document.querySelector('.auth-card form');

    function updateRegisterLink() {
        const selectedRole = roleSelect.value;

        if (selectedRole === 'parent') {
            registerLink.href = "{{ url('/register/parent') }}";
            registerLink.style.display = 'inline';
            registerText.textContent = 'New here?';
            registerLink.textContent = 'Register Now';
        } else if (selectedRole === 'hospital') {
            registerLink.href = "{{ url('/register/hospital') }}";
            registerLink.style.display = 'inline';
            registerText.textContent = 'New here?';
            registerLink.textContent = 'Register Now';
        } else if (selectedRole === 'admin') {
            registerLink.style.display = 'none';
            registerText.textContent =
                'Admin accounts are created by the system administrator.';
        } else {
            registerLink.style.display = 'none';
            registerText.textContent = 'Select a role to register.';
        }
    }

    function updateRoleTiles() {
        roleTiles.forEach(tile => {
            const isSelected = tile.dataset.roleChoice === roleSelect.value;

            tile.classList.toggle('active', isSelected);
            tile.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
        });
    }

    roleTiles.forEach(tile => {
        tile.addEventListener('click', () => {
            roleSelect.value = tile.dataset.roleChoice;
            updateRoleTiles();
            updateRegisterLink();
        });
    });

    roleSelect.addEventListener('change', () => {
        updateRoleTiles();
        updateRegisterLink();
    });

    loginForm.addEventListener('submit', event => {
        if (!roleSelect.value) {
            event.preventDefault();
            roleTiles[0].focus();
            alert('Please select your login role.');
        }
    });

    updateRoleTiles();
    updateRegisterLink();
</script>
</body>
</html>
