@extends('layouts.app')
@section('title', 'Member Profile')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-person-circle text-danger"></i> Member Profile</h3>
    <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row g-4">
    {{-- Info Card --}}
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header">Personal Information</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th>Name</th><td>{{ $member->user->name }}</td></tr>
                    <tr><th>Email</th><td>{{ $member->user->email }}</td></tr>
                    <tr><th>Phone</th><td>{{ $member->phone ?? '—' }}</td></tr>
                    <tr><th>Birthdate</th><td>{{ $member->birthdate ?? '—' }}</td></tr>
                    <tr><th>Address</th><td>{{ $member->address ?? '—' }}</td></tr>
                    <tr><th>Plan</th><td>{{ $member->membershipPlan->name ?? '—' }}</td></tr>
                    <tr><th>Start</th><td>{{ $member->membership_start ?? '—' }}</td></tr>
                    <tr><th>End</th><td>{{ $member->membership_end ?? '—' }}</td></tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge {{ $member->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($member->status) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        {{-- Billing Logs --}}
        <div class="card mb-3">
            <div class="card-header">Billing Logs</div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Paid Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($member->billingLogs as $bill)
                        <tr>
                            <td>₱{{ number_format($bill->amount, 2) }}</td>
                            <td>{{ $bill->due_date }}</td>
                            <td>{{ $bill->paid_date ?? '—' }}</td>
                            <td>
                                <span class="badge
                                    {{ $bill->status === 'Paid' ? 'bg-success' :
                                       ($bill->status === 'Overdue' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ $bill->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No billing logs.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Trainer Assignments --}}
        <div class="card">
            <div class="card-header">Trainer Assignments</div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Trainer</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($member->trainerAssignments as $assignment)
                        <tr>
                            <td>{{ $assignment->trainer->user->name ?? '—' }}</td>
                            <td>{{ $assignment->start_date ?? '—' }}</td>
                            <td>{{ $assignment->end_date ?? '—' }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ ucfirst($assignment->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No assignments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection