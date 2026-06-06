<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Choose Plan — Gym Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #111; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 0; }
        .wrap { background: #1e1e1e; border-radius: 12px; padding: 2.5rem; width: 100%; max-width: 520px; }
        h4 { color: #fff; }
        .form-select { background: #2c2c2c; border: 1px solid #444; color: #fff; }
        .form-select:focus { background: #2c2c2c; color: #fff; border-color: #c0392b; box-shadow: none; }
        .form-select option { background: #2c2c2c; }
        .form-label { color: #bbb; }
        .btn-gym { background-color: #c0392b; border: none; color: #fff; width: 100%; padding: .7rem; font-weight: 600; border-radius: 6px; }
        .btn-gym:hover { background-color: #a93226; color: #fff; }
        a { color: #c0392b; }
    </style>
</head>
<body>
<div class="wrap">
    <h4 class="mb-1">Choose Your Membership Plan</h4>
    <p class="text-secondary mb-4" style="font-size:.9rem">You can change this anytime from your dashboard.</p>

    <form method="POST" action="{{ route('member.save-plan') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label">Membership Plan</label>
            <select name="membership_plan_id" class="form-select @error('membership_plan_id') is-invalid @enderror" required>
                <option value="">-- Select a Plan --</option>
                @foreach($plans as $plan)
                    <option value="{{ $plan->id }}">
                        {{ $plan->name }} — ₱{{ number_format($plan->fee, 2) }}/mo
                    </option>
                @endforeach
            </select>
            @error('membership_plan_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-gym">Confirm Plan</button>
    </form>

    <div class="text-center mt-3">
        <a href="{{ route('member.getstarted') }}">← Back</a>
    </div>
</div>
</body>
</html>