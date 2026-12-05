
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Salesly</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            min-height: 580px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }

        .login-brand {
            background: linear-gradient(135deg, #4338ca, #6366f1);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 55px;
        }

        .login-brand h1 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .login-brand p {
            font-size: 16px;
            line-height: 1.8;
            color: rgba(255,255,255,0.85);
        }

        .brand-icon {
            font-size: 55px;
            margin-bottom: 25px;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 55px 45px;
        }

        .login-title {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
        }

        .login-subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #374151;
        }

        .form-control {
            min-height: 48px;
            border-radius: 9px;
            padding: 12px 15px;
        }

        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 0.2rem rgba(99,102,241,.15);
        }

        .btn-login {
            background: #4f46e5;
            border: none;
            color: white;
            min-height: 48px;
            border-radius: 9px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-login:hover {
            background: #4338ca;
            color: white;
        }

        .login-footer {
            font-size: 12px;
            color: #9ca3af;
            text-align: center;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .login-wrapper {
                padding: 20px 15px;
            }

            .login-container {
                max-width: 480px;
                min-height: auto;
                grid-template-columns: 1fr;
                border-radius: 15px;
            }

            .login-brand {
                padding: 30px 25px;
                text-align: center;
                align-items: center;
            }

            .login-brand h1 {
                font-size: 30px;
                margin-bottom: 8px;
            }

            .login-brand p {
                font-size: 13px;
                margin-bottom: 0;
            }

            .brand-icon {
                font-size: 35px;
                margin-bottom: 10px;
            }

            .login-form {
                padding: 35px 25px;
            }

            .login-title {
                font-size: 24px;
            }
        }

        @media (max-width: 380px) {
            .login-form {
                padding: 28px 18px;
            }

            .login-brand {
                padding: 25px 18px;
            }

            .login-title {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-container">

        <!-- Branding -->
        <div class="login-brand">
            <div class="brand-icon">🛒</div>

            <h1>Salesly</h1>

            <p>
                Sistem manajemen penjualan dan kasir modern.
                Kelola produk, transaksi, dan laporan penjualan
                dengan lebih mudah dan efisien.
            </p>
        </div>

        <!-- Login Form -->
        <div class="login-form">

            <h2 class="login-title">Selamat Datang!</h2>

            <p class="login-subtitle">
                Silakan masuk menggunakan akun Salesly Anda.
            </p>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <!-- Remember -->
                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-2 mb-4">

                    <div class="form-check">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember"
                        >

                        <label class="form-check-label"
                               for="remember">
                            Ingat saya
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-decoration-none small">
                            Lupa password?
                        </a>
                    @endif

                </div>

                <!-- Submit -->
                <button type="submit"
                        class="btn btn-login w-100">
                    Masuk ke Salesly
                </button>

            </form>

            <div class="login-footer">
                © {{ date('Y') }} Salesly. All rights reserved.
            </div>

        </div>

    </div>

</div>

</body>
</html>
