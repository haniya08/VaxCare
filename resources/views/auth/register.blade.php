
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create your VaxCare account">
    <title>Create Account | VaxCare</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
</head>

<body class="auth-body register-page-body">

   

    <main class="register-page">

        <div class="register-layout">

            <!-- LEFT: VAXCARE INFORMATION PANEL -->
            <section class="register-info-panel">

                <a class="register-brand" href="{{ url('/') }}">
                    <span class="register-brand-icon">
                        <i class="bi bi-grid-1x2-fill"></i>
                    </span>

                    <span>
                        <strong>VaxCare</strong>
                        <small>Vaccination Management System</small>
                    </span>
                </a>

                <div class="register-info-content">

                    <span class="register-eyebrow">
                        YOUR HEALTHCARE, CONNECTED
                    </span>

                    <h1>
                        Better healthcare starts with the right connection.
                    </h1>

                    <p>
                        Join VaxCare to simplify vaccination management,
                        appointment coordination and healthcare records.
                    </p>

                    <div class="register-benefits">

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Easy vaccination appointment management</span>
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Organized child vaccination records</span>
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Connected parents and hospitals</span>
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Better healthcare coordination</span>
                        </div>

                    </div>

                </div>

                <div class="register-info-bottom">
                    Making vaccination management more accessible.
                </div>

            </section>


            <!-- RIGHT: ACCOUNT SELECTION -->
            <section class="register-card">

                <div class="register-form-heading">

                    <p class="eyebrow mb-1">GET STARTED WITH VAXCARE</p>

                    <h2>Create Your Account</h2>

                    <p>
                        Choose the account type that best describes you.
                    </p>

                </div>


                <div class="register-options">

                    <!-- PARENT -->
                    <a href="{{ url('/register/parent') }}"
                       class="register-option">

                        <span class="register-option-icon">
                            <i class="bi bi-people"></i>
                        </span>

                        <span class="register-option-content">
                            <strong>Register as a Parent</strong>
                            <small>
                                Manage your children's vaccination records
                                and appointments.
                            </small>
                        </span>

                        <span class="register-option-check">
                            <i class="bi bi-check-lg"></i>
                        </span>

                    </a>


                    <!-- HOSPITAL -->
                    <a href="{{ url('/register/hospital') }}"
                       class="register-option">

                        <span class="register-option-icon">
                            <i class="bi bi-hospital"></i>
                        </span>

                        <span class="register-option-content">
                            <strong>Register as a Hospital</strong>
                            <small>
                                Manage approved appointments and
                                vaccination outcomes.
                            </small>
                        </span>

                        <span class="register-option-check">
                            <i class="bi bi-check-lg"></i>
                        </span>

                    </a>

                </div>


                <div class="register-footer">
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
