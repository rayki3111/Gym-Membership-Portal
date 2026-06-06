<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Get Started — Gym Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #111; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card-choice { background: #1e1e1e; border: 1px solid #333; border-radius: 12px; padding: 2rem; text-align: center; color: #fff; transition: border-color .2s; }
        .card-choice:hover { border-color: #c0392b; }
        .card-choice .icon { font-size: 2.5rem; margin-bottom: 1rem; }
        .btn-gym { background-color: #c0392b; border: none; color: #fff; padding: .6rem 1.5rem; font-weight: 600; border-radius: 6px; }
        .btn-gym:hover { background-color: #a93226; color: #fff; }
        .btn-skip { color: #777; font-size: .9rem; }
        .btn-skip:hover { color: #fff; }
        h2 { color: #fff; }
        p { color: #aaa; }
    </style>
</head>
<body>
<div class="container" style="max-width: 700px;">
    <h2 class="text-center mb-2">Welcome, {{ Auth::user()->name }}! 👋</h2>
    <p class="text-center mb-4">What would you like to do?</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card-choice">
                <div class="icon">🏋️</div>
                <h5>Join a Membership Plan</h5>
                <p class="small">Choose a plan that fits your fitness goals.</p>
                <a href="{{ route('member.choose-plan') }}" class="btn btn-gym">Choose Plan</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-choice">
                <div class="icon">🎓</div>
                <h5>Apply as a Trainer</h5>
                <p class="small">Submit your credentials for admin verification.</p>
                <a href="{{ route('member.apply-trainer') }}" class="btn btn-gym">Apply Now</a>
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('member.dashboard') }}" class="btn-skip">Skip for now →</a>
    </div>
</div>
</body>
</html>