<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name') }}</title>
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #0ea5e9 100%);
        }
        .login-card {
            max-width: 420px;
            border: 0;
            border-radius: 1rem;
        }
        .login-logo {
            width: 60px;
            height: 60px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

    <div class="card login-card shadow-lg w-100">
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <div class="login-logo mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-primary text-white fs-3 fw-bold">
                    {{ strtoupper(substr(config('app.name'), 0, 1)) }}
                </div>
                <h4 class="fw-bold mb-1">Selamat Datang</h4>
                <p class="text-muted mb-0">Masuk untuk melanjutkan ke {{ config('app.name') }}</p>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-floating mb-3">
                    <input type="email" name="email" id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="Email" required autofocus>
                    <label for="email">Email</label>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating mb-3">
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Password" required>
                    <label for="password">Password</label>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                &copy; {{ date('Y') }} {{ config('app.name') }}
            </p>
        </div>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>