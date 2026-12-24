
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Registration | VaxCare</title>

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

                <span class="account-register-eyebrow">HOSPITAL PORTAL</span>

                <h1>Better coordination for better patient care.</h1>

                <p>
                    Register your hospital with VaxCare to manage
                    approved appointments and vaccination outcomes.
                </p>

                <div class="account-register-benefits">
                    <div><i class="bi bi-check-circle-fill"></i><span>Manage approved appointments</span></div>
                    <div><i class="bi bi-check-circle-fill"></i><span>Update vaccination outcomes</span></div>
                    <div><i class="bi bi-check-circle-fill"></i><span>Maintain vaccination records</span></div>
                    <div><i class="bi bi-check-circle-fill"></i><span>Coordinate with parents</span></div>
                </div>

            </div>

            <div class="account-register-bottom">
                Making vaccination management more accessible.
            </div>

        </section>

        <section class="account-register-form-panel">

            <div class="account-register-heading">
                <p class="eyebrow mb-1">HOSPITAL REGISTRATION</p>
                <h2>Register Hospital</h2>
                <p>Enter your hospital details to create an account.</p>
            </div>

            <form class="account-register-form"
                  action="{{ url('/register/hospital') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="hospital_name">Hospital Name</label>
                    <input class="form-control" id="hospital_name" name="hospital_name"
                        type="text" value="{{ old('hospital_name') }}" required>
                    @error('hospital_name') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">Email Address</label>
                    <input class="form-control" id="email" name="email"
                        type="email" value="{{ old('email') }}" required>
                    @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="address">Hospital Address</label>
                    <input class="form-control" id="address" name="address"
                        type="text" value="{{ old('address') }}" required>
                    @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="location">City / Location</label>
                    <input class="form-control" id="location" name="location"
                        type="text" value="{{ old('location') }}">
                    @error('location') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input class="form-control" id="phone" name="phone"
                        type="text" value="{{ old('phone') }}">
                    @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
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
                    <i class="bi bi-hospital me-1"></i>
                    Create Hospital Account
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
