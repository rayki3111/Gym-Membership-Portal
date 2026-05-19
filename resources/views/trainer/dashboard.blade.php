@extends('layouts.app')
@section('title', 'Trainer Dashboard')

@section('content')
<h3 class="fw-bold mb-4">
    <i class="bi bi-person-badge-fill text-danger"></i>
    Welcome, {{ $user->name }}
</h3>

{{-- Status Banner --}}
@if($trainer && $trainer->status === 'pending')
    <div class="alert alert-warning">
        <i class="bi bi-hourglass-split"></i>
        Your account is still <strong>pending admin approval</strong>.
        You will have full access once approved.
    </div>
@endif

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="number text-success">{{ $activeCount }}</div>
            <div class="label"><i class="bi bi-check-circle-fill"></i> Active Members</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="number text-warning">{{ $pendingCount }}</div>
            <div class="label"><i class="bi bi-hourglass-split"></i> Pending Requests</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="number">{{ $completedCount }}</div>
            <div class="label"><i class="bi bi-flag-fill"></i> Completed</div>
        </div>
    </div>
</div>

{{-- Profile Info --}}
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">My Profile</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th style="width:45%">Name</th>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>{{ $trainer->phone ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Specialization</th>
                        <td>{{ $trainer->specialization ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge
                                {{ $trainer->status === 'active'  ? 'bg-success' :
                                   ($trainer->status === 'pending' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                {{ ucfirst($trainer->status) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Assigned Members --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">My Assigned Members</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Member Name</th>
                            <th>Plan</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trainer->assignments as $assignment)
                        <tr>
                            <td>{{ $assignment->member->user->name ?? '—' }}</td>
                            <td>
                                {{ $assignment->member->membershipPlan->name ?? '—' }}
                            </td>
                            <td>{{ $assignment->start_date ?? '—' }}</td>
                            <td>{{ $assignment->end_date ?? '—' }}</td>
                            <td>
                                <span class="badge
                                    {{ $assignment->status === 'active'    ? 'bg-success' :
                                       ($assignment->status === 'pending'   ? 'bg-warning text-dark' :
                                       ($assignment->status === 'completed' ? 'bg-info text-dark'
                                                                            : 'bg-secondary')) }}">
                                    {{ ucfirst($assignment->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No members assigned yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection