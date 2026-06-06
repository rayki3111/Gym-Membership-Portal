<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply as Trainer — Gym Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #111; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 0; }
        .wrap { background: #1e1e1e; border-radius: 12px; padding: 2.5rem; width: 100%; max-width: 520px; }
        h4 { color: #fff; }
        .form-control { background: #2c2c2c; border: 1px solid #444; color: #fff; }
        .form-control:focus { background: #2c2c2c; color: #fff; border-color: #c0392b; box-shadow: none; }
        .form-label { color: #bbb; }
        .btn-gym { background-color: #c0392b; border: none; color: #fff; width: 100%; padding: .7rem; font-weight: 600; border-radius: 6px; }
        .btn-gym:hover { background-color: #a93226; color: #fff; }
        a { color: #c0392b; }
    </style>
</head>
<body>
<div class="wrap">
    <h4 class="mb-1">Apply as a Trainer</h4>
    <p class="text-secondary mb-4" style="font-size:.9rem">Your application will be reviewed by admin before activation.</p>

    <form method="POST" action="{{ route('member.submit-trainer') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Specialization <span class="text-danger">*</span></label>
            <input type="text" name="specialization" class="form-control @error('specialization') is-invalid @enderror"
                   placeholder="e.g. Weight Training, Yoga" value="{{ old('specialization') }}" required>
            @error('specialization') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label class="form-label">License / Proof of Certification <span class="text-danger">*</span></label>
            <input type="file" name="license_image" class="form-control @error('license_image') is-invalid @enderror"
                   accept="image/*" required>
            @error('license_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <small class="text-secondary">JPG or PNG, max 2MB.</small>
        </div>
        <button type="submit" class="btn btn-gym">Submit Application</button>
    </form>

    <div class="text-center mt-3">
        <a href="{{ route('member.getstarted') }}">← Back</a>
    </div>
</div>
</body>
</html>