<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password — Gym Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #111; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card-box { background: #1e1e1e; border-radius: 12px; padding: 2.5rem; width: 100%; max-width: 460px; }
        .brand { color: #c0392b; font-size: 1.6rem; font-weight: 800; letter-spacing: 2px; text-align: center; margin-bottom: 1.5rem; }
        .form-control { background: #2c2c2c; border: 1px solid #444; color: #fff; }
        .form-control:focus { background: #2c2c2c; color: #fff; border-color: #c0392b; box-shadow: none; }
        .form-label { color: #bbb; }
        .btn-gym { background-color: #c0392b; border: none; color: #fff; width: 100%; padding: .7rem; font-weight: 600; border-radius: 6px; }
        .btn-gym:hover { background-color: #a93226; color: #fff; }
        a { color: #c0392b; }
    </style>
</head>
<body>
<div class="card-box">
    <div class="brand">⚡ GYM PORTAL</div>
    <h6 class="text-center text-secondary mb-4">Set a New Password</h6>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $request->email) }}" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-gym">Reset Password</button>
    </form>

    <div class="text-center mt-3" style="color:#777;">
        <a href="{{ route('login') }}">← Back to Login</a>
    </div>
</div>
</body>
</html>
