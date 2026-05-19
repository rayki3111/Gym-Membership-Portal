<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Portal — @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --gym-red: #c0392b;
            --gym-dark: #111111;
            --gym-gray: #1e1e1e;
            --gym-light: #f5f5f5;
        }
        body { background-color: var(--gym-light); font-family: 'Segoe UI', sans-serif; }

        .navbar { background-color: var(--gym-dark); border-bottom: 3px solid var(--gym-red); }
        .navbar-brand { color: var(--gym-red) !important; font-weight: 800; font-size: 1.4rem; letter-spacing: 1px; }
        .navbar .nav-link { color: #ccc !important; }
        .navbar .nav-link:hover { color: #fff !important; }

        .sidebar {
            background-color: var(--gym-gray);
            min-height: calc(100vh - 60px);
            padding-top: 1.5rem;
            width: 230px;
            position: fixed;
            top: 56px;
            left: 0;
        }
        .sidebar .nav-link {
            color: #bbb;
            padding: .6rem 1.2rem;
            border-radius: 6px;
            margin: 2px 8px;
            font-size: .92rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: var(--gym-red);
            color: #fff;
        }
        .sidebar .nav-link i { margin-right: 8px; }

        .main-content { margin-left: 230px; padding: 2rem; }

        .card { border: none; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.07); }
        .card-header {
            background-color: var(--gym-dark);
            color: #fff;
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
        }

        .btn-danger  { background-color: var(--gym-red); border-color: var(--gym-red); }
        .btn-outline-danger { border-color: var(--gym-red); color: var(--gym-red); }
        .btn-outline-danger:hover { background-color: var(--gym-red); color: #fff; }

        .badge-unpaid  { background-color: #e74c3c; }
        .badge-paid    { background-color: #27ae60; }
        .badge-overdue { background-color: #e67e22; }

        .stat-card {
            background: var(--gym-dark);
            color: #fff;
            border-radius: 10px;
            padding: 1.4rem;
        }
        .stat-card .number { font-size: 2rem; font-weight: 700; color: var(--gym-red); }
        .stat-card .label  { font-size: .85rem; color: #aaa; }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

{{-- Top Navbar --}}
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="bi bi-lightning-fill"></i> GYM PORTAL</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-white-50 small">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="d-flex">
    {{-- Sidebar --}}
    <div class="sidebar">
        @if(Auth::user()->role === 'admin')
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.plans.index') }}"
                       class="nav-link {{ request()->routeIs('admin.plans.*') ? 'active' : '' }}">
                        <i class="bi bi-card-list"></i> Membership Plans
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.members.index') }}"
                       class="nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i> Members
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.trainers.index') }}"
                       class="nav-link {{ request()->routeIs('admin.trainers.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge-fill"></i> Trainers
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.assignments.index') }}"
                       class="nav-link {{ request()->routeIs('admin.assignments.*') ? 'active' : '' }}">
                        <i class="bi bi-link-45deg"></i> Assignments
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.billing.index') }}"
                       class="nav-link {{ request()->routeIs('admin.billing.*') ? 'active' : '' }}">
                        <i class="bi bi-receipt"></i> Billing Logs
                    </a>
                </li>
            </ul>
        @elseif(Auth::user()->role === 'member')
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('member.dashboard') }}" class="nav-link active">
                        <i class="bi bi-house-fill"></i> My Dashboard
                    </a>
                </li>
            </ul>
        @elseif(Auth::user()->role === 'trainer')
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('trainer.dashboard') }}" class="nav-link active">
                        <i class="bi bi-house-fill"></i> My Dashboard
                    </a>
                </li>
            </ul>
        @endif
    </div>

    {{-- Page Content --}}
    <div class="main-content flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>