
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration | VaxCare</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="auth-body">


    <main class="auth-page">
        <section class="auth-card">

            <a class="auth-brand" href="/">
                <span class="brand-icon">
                    <i class="bi bi-grid-1x2-fill"></i>
                </span>
                <span>
                    <strong>VaxCare</strong>
                    <small>Vaccination Management System</small>
                </span>
            </a>

            <div class="auth-visual">
                <img src="{{ asset('assets/images/png/dasher-ui-bootstrap-5.jpg') }}"
                    alt="VaxCare dashboard">
            </div>

            <form action="{{ url('/register/admin') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <p class="eyebrow mb-1">Administrator Portal</p>
                    <h1 class="h3 mb-1">Admin Setup</h1>
                    <p class="text-muted mb-0">Create the system administrator account.</p>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="name">Full Name</label>
                    <input class="form-control" id="name" name="name"
                        type="text" value="{{ old('name') }}" required>
                    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">Email Address</label>
                    <input class="form-control" id="email" name="email"
                        type="email" value="{{ old('email') }}" required>
                    @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" id="password" name="password"
                        type="password" required>
                    @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                    <input class="form-control" id="password_confirmation"
                        name="password_confirmation" type="password" required>
                </div>

                <button class="btn btn-primary w-100" type="submit">
                    <i class="bi bi-shield-lock"></i> Create Admin Account
                </button>
            </form>

            <div class="auth-footer">
                Already have an account?
                <a href="{{ url('/login') }}">Sign in</a>
            </div>

        </section>
    </main>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
