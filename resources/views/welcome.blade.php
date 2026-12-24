
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VaxCare | Vaccination Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #f7f9fc;
            color: #182b49;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 24px;
        }

        .hero {
            width: 100%;
            max-width: 850px;
            text-align: center;
        }

        .brand {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 3px;
            color: #3478c8;
            margin-bottom: 35px;
        }

        .hero h1 {
            font-size: clamp(38px, 7vw, 64px);
            line-height: 1.15;
            margin-bottom: 22px;
            font-weight: 700;
            letter-spacing: -2px;
        }

        .hero h1 span {
            color: #3478c8;
        }

        .hero p {
            max-width: 600px;
            margin: 0 auto 35px;
            color: #68778c;
            font-size: 17px;
            line-height: 1.8;
        }

        .login-btn {
            display: inline-block;
            padding: 15px 38px;
            background: #3478c8;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .login-btn:hover {
            background: #245f9f;
            transform: translateY(-2px);
        }

        footer {
            padding: 22px;
            text-align: center;
            border-top: 1px solid #e5eaf0;
            color: #8995a5;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            main {
                padding: 40px 22px;
            }

            .hero h1 {
                letter-spacing: -1px;
            }

            .hero p {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <main>
        <section class="hero">

            <div class="brand">VAXCARE</div>

            <h1>
                Better Care.<br>
                <span>Healthier Futures.</span>
            </h1>

            <p>
                A smarter way to manage vaccination records.
                VaxCare connects parents, hospitals, and administrators
                through one simple vaccination management system.
            </p>

            <a href="{{ url('/login') }}" class="login-btn">
                Login / Get Started
            </a>

        </section>
    </main>

    <footer>
        © {{ date('Y') }} VaxCare. All rights reserved.
        Vaccination Management System.
    </footer>

</body>
</html>
