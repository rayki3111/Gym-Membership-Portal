<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register — Gym Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #111; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 0; }
        .reg-card { background: #1e1e1e; border-radius: 12px; padding: 2.5rem; width: 100%; max-width: 520px; }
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

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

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

        <div class="mb-3">
            <label class="form-label">I am registering as a</label>
            <select name="role" id="roleSelect" class="form-select @error('role') is-invalid @enderror" required>
                <option value="">-- Select Role --</option>
                <option value="member"  {{ old('role') === 'member'  ? 'selected' : '' }}>Member</option>
                <option value="trainer" {{ old('role') === 'trainer' ? 'selected' : '' }}>Trainer</option>
            </select>
            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>

        {{-- Member-only fields --}}
        <div id="memberFields" style="display:none;">
            <div class="section-title">Member Details</div>
            <div class="mb-3">
                <label class="form-label">Membership Plan</label>
                <select name="membership_plan_id" class="form-select @error('membership_plan_id') is-invalid @enderror">
                    <option value="">-- Select Plan --</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" {{ old('membership_plan_id') == $plan->id ? 'selected' : '' }}>
                            {{ $plan->name }} — ₱{{ number_format($plan->fee, 2) }}/mo
                        </option>
                    @endforeach
                </select>
                @error('membership_plan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Birthdate</label>
                <input type="date" name="birthdate" class="form-control" value="{{ old('birthdate') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address') }}">
            </div>
        </div>

        {{-- Trainer-only fields --}}
        <div id="trainerFields" style="display:none;">
            <div class="section-title">Trainer Details</div>
            <div class="mb-3">
                <label class="form-label">Specialization</label>
                <input type="text" name="specialization" class="form-control"
                       placeholder="e.g. Weight Training, Yoga" value="{{ old('specialization') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">License / Proof of Certification <span class="text-danger">*</span></label>
                <input type="file" name="license_image" class="form-control @error('license_image') is-invalid @enderror"
                       accept="image/*">
                @error('license_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-secondary">JPG or PNG, max 2MB. Your account will be reviewed by admin before activation.</small>
            </div>
        </div>

        <button type="submit" class="btn btn-gym mt-2">Register</button>
    </form>

    <div class="text-center mt-3" style="color:#777;">
        Already have an account? <a href="{{ route('login') }}">Login here</a>
    </div>
</div>

<script>
    const roleSelect = document.getElementById('roleSelect');
    const memberFields  = document.getElementById('memberFields');
    const trainerFields = document.getElementById('trainerFields');

    function toggleFields() {
        const val = roleSelect.value;
        memberFields.style.display  = val === 'member'  ? 'block' : 'none';
        trainerFields.style.display = val === 'trainer' ? 'block' : 'none';
    }

    roleSelect.addEventListener('change', toggleFields);
    toggleFields(); // run on page load in case of old input
</script>
</body>
</html>