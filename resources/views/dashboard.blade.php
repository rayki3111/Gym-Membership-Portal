@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')
<h3 class="fw-bold mb-4">
    <i class="bi bi-house-fill text-danger"></i>
    Welcome, {{ $user->name }}
</h3>

{{-- No Plan Banner --}}
@if(!$member->membership_plan_id && !$trainerPending)
<div class="alert alert-warning d-flex align-items-center justify-content-between mb-4">
    <span><i class="bi bi-exclamation-circle-fill me-2"></i> You have no membership plan yet and no trainer application.</span>
    <a href="{{ route('member.getstarted') }}" class="btn btn-sm btn-warning fw-bold">Get Started</a>
</div>
@endif

{{-- Trainer Pending Banner --}}
@if($trainerPending)
<div class="alert alert-info d-flex align-items-center mb-4">
    <i class="bi bi-hourglass-split me-2"></i>
    Your <strong>&nbsp;trainer application&nbsp;</strong> is pending admin approval.
</div>
@endif

<div class="row g-4">

    {{-- Left Column --}}
    <div class="col-md-5">

        {{-- Profile Card --}}
        <div class="card mb-4">
            <div class="card-header">My Profile</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th style="width:40%">Name</th>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>{{ $member->phone ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Birthdate</th>
                        <td>{{ $member->birthdate ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Street</th>
                        <td>{{ $member->address_street ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Unit</th>
                        <td>{{ $member->address_unit ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Subdivision</th>
                        <td>{{ $member->address_subdivision ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>City</th>
                        <td>{{ $member->address_city ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Province</th>
                        <td>{{ $member->address_province ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>ZIP</th>
                        <td>{{ $member->address_zip ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Plan</th>
                        <td>
                            @if($member->membershipPlan)
                                <span class="badge bg-danger">{{ $member->membershipPlan->name }}</span>
                            @else
                                <span class="badge bg-secondary">No Plan</span>
                                <a href="{{ route('member.choose-plan') }}" class="btn btn-sm btn-outline-danger ms-2">Choose Plan</a>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Start</th>
                        <td>{{ $member->membership_start ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>End</th>
                        <td>{{ $member->membership_end ?? '—' }}</td>
                    </tr>
                </table>

                {{-- Apply as Trainer button (only if no plan, no pending trainer app) --}}
                @if(!$member->membership_plan_id && !$trainerPending)
                <div class="mt-3">
                    <a href="{{ route('member.apply-trainer') }}" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-person-badge"></i> Apply as Trainer
                    </a>
                </div>
                @endif
            </div>
        </div>

        {{-- Billing Status Card --}}
        <div class="card mb-4">
            <div class="card-header">Latest Billing Status</div>
            <div class="card-body">
                @if($latestBill)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Amount</span>
                        <strong>₱{{ number_format($latestBill->amount, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Due Date</span>
                        <strong>{{ $latestBill->due_date }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Paid Date</span>
                        <strong>{{ $latestBill->paid_date ?? '—' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Status</span>
                        <span class="badge fs-6
                            {{ $latestBill->status === 'Paid'    ? 'bg-success' :
                               ($latestBill->status === 'Overdue' ? 'bg-warning text-dark' : 'bg-danger') }}">
                            {{ $latestBill->status }}
                        </span>
                    </div>
                    @if($latestBill->status === 'Unpaid')
                        <div class="alert alert-warning mt-3 mb-0 py-2 small">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            You have an unpaid bill. Please settle it at the gym counter.
                        </div>
                    @elseif($latestBill->status === 'Overdue')
                        <div class="alert alert-danger mt-3 mb-0 py-2 small">
                            <i class="bi bi-x-circle-fill"></i>
                            Your bill is overdue! Please contact the gym immediately.
                        </div>
                    @endif
                @else
                    <p class="text-muted mb-0">No billing records found.</p>
                @endif
            </div>
        </div>

    </div>

    {{-- Right Column --}}
    <div class="col-md-7">

        {{-- Trainer Assignment Status --}}
        <div class="card mb-4">
            <div class="card-header">My Trainer</div>
            <div class="card-body">
                @if($activeAssignment)
                    <div class="d-flex align-items-center gap-3">
                        <div>
                            <i class="bi bi-person-badge-fill text-danger" style="font-size:2.5rem;"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5">
                                {{ $activeAssignment->trainer->user->name ?? '—' }}
                            </div>
                            <div class="text-muted small">
                                {{ $activeAssignment->trainer->specialization ?? 'General Training' }}
                            </div>
                            <div class="small mt-1">
                                <span class="badge bg-success">Active</span>
                                &nbsp;
                                {{ $activeAssignment->start_date }} → {{ $activeAssignment->end_date }}
                            </div>
                        </div>
                    </div>
                @elseif($pendingRequest)
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-hourglass-split"></i>
                        Your trainer request is <strong>pending admin approval</strong>.
                        Requested trainer:
                        <strong>{{ $pendingRequest->trainer->user->name ?? '—' }}</strong>
                    </div>
                @else
                    <p class="text-muted mb-0">You have no trainer assigned yet.</p>
                @endif
            </div>
        </div>

        {{-- Request a Trainer (only if has a plan) --}}
        @if($member->membership_plan_id && !$activeAssignment && !$pendingRequest)
        <div class="card mb-4">
            <div class="card-header">Request a Trainer</div>
            <div class="card-body">
                @if($availableTrainers->isEmpty())
                    <p class="text-muted mb-0">No trainers available at the moment.</p>
                @else
                    <form method="POST" action="{{ route('member.requestTrainer') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Choose a Trainer</label>
                            <select name="trainer_id" class="form-select @error('trainer_id') is-invalid @enderror">
                                <option value="">-- Select Trainer --</option>
                                @foreach($availableTrainers as $trainer)
                                    <option value="{{ $trainer->id }}">
                                        {{ $trainer->user->name }}
                                        @if($trainer->specialization)
                                            — {{ $trainer->specialization }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('trainer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-send"></i> Submit Request
                        </button>
                    </form>
                @endif
            </div>
        </div>
        @endif

        {{-- Billing History --}}
        <div class="card">
            <div class="card-header">Billing History</div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Plan</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Paid Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($member->billingLogs as $bill)
                        <tr>
                            <td>{{ $bill->membershipPlan->name ?? '—' }}</td>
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
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">No billing history yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection