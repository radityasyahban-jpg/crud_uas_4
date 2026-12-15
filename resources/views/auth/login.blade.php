
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Workshop IT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background:
                linear-gradient(rgba(0, 0, 0, 0.60), rgba(0, 0, 0, 0.70)),
                url("{{ asset('images/background-login.webp') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.35);
            text-align: center;
        }

        .login-logo {
            width: 125px;
            height: 125px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 15px;
            border: 4px solid #198754;
        }

        .login-title {
            font-weight: bold;
            color: #198754;
        }

        .form-control {
            padding: 11px;
        }

        .btn-login {
            width: 100%;
            padding: 11px;
            font-weight: bold;
            background-color: #198754;
            border: none;
        }

        .btn-login:hover {
            background-color: #146c43;
        }
    </style>
</head>
<body>

    <div class="login-card">

        <img src="{{ asset('images/logo-workshop.webp') }}"
             alt="Logo Workshop IT"
             class="login-logo">

        <h3 class="login-title">WORKSHOP IT</h3>
        <p class="text-muted mb-4">Login Administrator</p>

        @if ($errors->any())
            <div class="alert alert-danger text-start">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3 text-start">
                <label class="form-label">Username</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Masukkan username"
                       value="{{ old('username') }}"
                       required>
            </div>

            <div class="mb-4 text-start">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>
            </div>

            <button type="submit" class="btn btn-success btn-login">
                LOGIN
            </button>
        </form>

        <p class="text-muted mt-4 mb-0 small">
            &copy; 2026 Workshop IT
        </p>

    </div>

</body>
</html>
