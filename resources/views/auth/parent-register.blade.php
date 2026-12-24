
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Registration | VaxCare</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/account-register.css') }}">
</head>

<body class="account-register-body">



<main class="account-register-page">
    <div class="account-register-layout">

        <section class="account-register-info">

            <a class="account-register-brand" href="/">
                <span class="account-register-brand-icon">
                    <i class="bi bi-grid-1x2-fill"></i>
                </span>
                <span>
                    <strong>VaxCare</strong>
                    <small>Vaccination Management System</small>
                </span>
            </a>

            <div class="account-register-info-content">

                <span class="account-register-eyebrow">PARENT PORTAL</span>

                <h1>Stay connected to your child's healthcare.</h1>

                <p>
                    Create your parent account to organize vaccination
                    appointments and keep track of your child's records.
                </p>

                <div class="account-register-benefits">
                    <div><i class="bi bi-check-circle-fill"></i><span>Manage your child's vaccination records</span></div>
                    <div><i class="bi bi-check-circle-fill"></i><span>Request vaccination appointments</span></div>
                    <div><i class="bi bi-check-circle-fill"></i><span>Connect with registered hospitals</span></div>
                    <div><i class="bi bi-check-circle-fill"></i><span>Track appointment updates</span></div>
                </div>

            </div>

            <div class="account-register-bottom">
                Making vaccination management more accessible.
            </div>

        </section>

        <section class="account-register-form-panel">

            <div class="account-register-heading">
                <p class="eyebrow mb-1">PARENT REGISTRATION</p>
                <h2>Create Account</h2>
                <p>Enter your details to get started with VaxCare.</p>
            </div>

            <form class="account-register-form"
                  action="{{ url('/register/parent') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="registerName">Full Name</label>
                    <input class="form-control" id="registerName" name="name"
                        type="text" value="{{ old('name') }}" required>
                    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="registerEmail">Email Address</label>
                    <input class="form-control" id="registerEmail" name="email"
                        type="email" value="{{ old('email') }}" required>
                    @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input class="form-control" id="phone" name="phone"
                        type="text" value="{{ old('phone') }}">
                    @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="address">Address</label>
                    <input class="form-control" id="address" name="address"
                        type="text" value="{{ old('address') }}">
                    @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="registerPassword">Password</label>
                    <input class="form-control" id="registerPassword" name="password"
                        type="password" required>
                    @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                    <input class="form-control" id="password_confirmation"
                        name="password_confirmation" type="password" required>
                </div>

                <button class="btn btn-primary w-100" type="submit">
                    <i class="bi bi-person-plus me-1"></i>
                    Create Parent Account
                </button>

            </form>

            <div class="account-register-footer">
                Already have an account?
                <a href="{{ url('/login') }}">Sign in</a>
            </div>

        </section>

    </div>
</main>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
