<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login — Gym Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #111; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #1e1e1e; border-radius: 12px; padding: 2.5rem; width: 100%; max-width: 420px; }
        .brand { color: #c0392b; font-size: 1.8rem; font-weight: 800; letter-spacing: 2px; text-align: center; margin-bottom: 1.5rem; }
        .form-control { background: #2c2c2c; border: 1px solid #444; color: #fff; }
        .form-control:focus { background: #2c2c2c; color: #fff; border-color: #c0392b; box-shadow: none; }
        .form-label { color: #bbb; }
        .btn-gym { background-color: #c0392b; border: none; color: #fff; width: 100%; padding: .7rem; font-weight: 600; border-radius: 6px; }
        .btn-gym:hover { background-color: #a93226; color: #fff; }
        a { color: #c0392b; }
        .alert-danger { background: #2c1a1a; border: 1px solid #c0392b; color: #f5a5a5; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">⚡ GYM PORTAL</div>

        @if(session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="invalid-feedback" style="color:#f5a5a5;">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <div class="invalid-feedback" style="color:#f5a5a5;">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                <label class="form-check-label" style="color:#bbb;" for="remember">Remember me</label>
            </div>
            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('password.request') }}" style="font-size:.85rem;">Forgot password?</a>
            </div>
            <button type="submit" class="btn btn-gym">Login</button>
        </form>
        <div class="text-center mt-3" style="color:#777;">
            No account? <a href="{{ route('register') }}">Register here</a>
        </div>
    </div>
</body>
</html>