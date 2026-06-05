<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register — Gym Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #111; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 0; }
        .reg-card { background: #1e1e1e; border-radius: 12px; padding: 2.5rem; width: 100%; max-width: 560px; }
        .brand { color: #c0392b; font-size: 1.6rem; font-weight: 800; letter-spacing: 2px; text-align: center; margin-bottom: 1.5rem; }
        .form-control, .form-select { background: #2c2c2c; border: 1px solid #444; color: #fff; }
        .form-control:focus, .form-select:focus { background: #2c2c2c; color: #fff; border-color: #c0392b; box-shadow: none; }
        .form-label { color: #bbb; }
        .form-select option { background: #2c2c2c; }
        .btn-gym { background-color: #c0392b; border: none; color: #fff; width: 100%; padding: .7rem; font-weight: 600; border-radius: 6px; }
        .btn-gym:hover { background-color: #a93226; color:#fff; }
        a { color: #c0392b; }
        .section-title { color: #c0392b; font-weight: 600; font-size: .85rem; text-transform: uppercase; letter-spacing: 1px; margin: 1rem 0 .5rem; border-bottom: 1px solid #333; padding-bottom: .3rem; }
    </style>
</head>
<body>
<div class="reg-card">
    <div class="brand">⚡ GYM PORTAL</div>
    <h6 class="text-center text-secondary mb-4">Create an Account</h6>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Account Info --}}
        <div class="section-title">Account Info</div>

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        {{-- Contact --}}
        <div class="section-title">Contact</div>

        <div class="mb-3">
            <label class="form-label">Phone <span class="text-danger">*</span></label>
            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                   value="{{ old('phone') }}" placeholder="09XXXXXXXXX" required>
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <small class="text-secondary">Must start with 09 followed by 9 digits (e.g. 09123456789)</small>
        </div>

        {{-- Member Details --}}
        <div class="section-title">Member Details</div>

        <div class="mb-3">
            <label class="form-label">Birthdate</label>
            <input type="date" name="birthdate" class="form-control @error('birthdate') is-invalid @enderror"
                   value="{{ old('birthdate') }}">
            @error('birthdate') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Membership Plan <span class="text-danger">*</span></label>
            <select name="membership_plan_id" class="form-select @error('membership_plan_id') is-invalid @enderror" required>
                <option value="">-- Select Plan --</option>
                @foreach($plans as $plan)
                    <option value="{{ $plan->id }}" {{ old('membership_plan_id') == $plan->id ? 'selected' : '' }}>
                        {{ $plan->name }} — ₱{{ number_format($plan->fee, 2) }}/mo
                    </option>
                @endforeach
            </select>
            @error('membership_plan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Address --}}
        <div class="section-title">Address</div>

        <div class="mb-3">
            <label class="form-label">Street <span class="text-danger">*</span></label>
            <input type="text" name="address_street" class="form-control @error('address_street') is-invalid @enderror"
                   value="{{ old('address_street') }}" placeholder="e.g. 123 Rizal St." required>
            @error('address_street') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Unit / House No.</label>
                <input type="text" name="address_unit" class="form-control @error('address_unit') is-invalid @enderror"
                       value="{{ old('address_unit') }}" placeholder="e.g. Unit 4B">
                @error('address_unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Subdivision / Barangay</label>
                <input type="text" name="address_subdivision" class="form-control @error('address_subdivision') is-invalid @enderror"
                       value="{{ old('address_subdivision') }}" placeholder="e.g. Brgy. San Antonio">
                @error('address_subdivision') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">City <span class="text-danger">*</span></label>
                <input type="text" name="address_city" class="form-control @error('address_city') is-invalid @enderror"
                       value="{{ old('address_city') }}" placeholder="e.g. Cebu City" required>
                @error('address_city') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Province <span class="text-danger">*</span></label>
                <input type="text" name="address_province" class="form-control @error('address_province') is-invalid @enderror"
                       value="{{ old('address_province') }}" placeholder="e.g. Cebu" required>
                @error('address_province') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">ZIP Code <span class="text-danger">*</span></label>
            <input type="text" name="address_zip" class="form-control @error('address_zip') is-invalid @enderror"
                   value="{{ old('address_zip') }}" placeholder="e.g. 6000" maxlength="4" required>
            @error('address_zip') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-gym mt-2">Register</button>
    </form>

    <div class="text-center mt-3" style="color:#777;">
        Already have an account? <a href="{{ route('login') }}">Login here</a>
    </div>
</div>
</body>
</html>