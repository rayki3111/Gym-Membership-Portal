@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-speedometer2 text-danger"></i> Admin Dashboard</h3>

{{-- Stat Cards Row 1 --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="number">{{ $totalMembers }}</div>
            <div class="label"><i class="bi bi-people-fill"></i> Active Members</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="number">{{ $totalTrainers }}</div>
            <div class="label"><i class="bi bi-person-badge-fill"></i> Active Trainers</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="number text-warning">{{ $pendingTrainers }}</div>
            <div class="label"><i class="bi bi-hourglass-split"></i> Pending Approvals</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="number text-success">₱{{ number_format($totalRevenue, 2) }}</div>
            <div class="label"><i class="bi bi-cash-stack"></i> Total Revenue</div>
        </div>
    </div>
</div>

{{-- Stat Cards Row 2 --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="number text-danger">{{ $unpaidBills }}</div>
            <div class="label"><i class="bi bi-x-circle-fill"></i> Unpaid Bills</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="number text-success">{{ $paidBills }}</div>
            <div class="label"><i class="bi bi-check-circle-fill"></i> Paid Bills</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="number text-warning">{{ $overdueBills }}</div>
            <div class="label"><i class="bi bi-exclamation-triangle-fill"></i> Overdue Bills</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="number">{{ $activeAssignments }}</div>
            <div class="label"><i class="bi bi-link-45deg"></i> Active Assignments</div>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">Members per Plan</div>
            <div class="card-body">
                <canvas id="planChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">Billing Status Breakdown</div>
            <div class="card-body">
                <canvas id="billingChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Recent Billing + Pending Trainers --}}
<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">Recent Billing Logs</div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Member</th>
                            <th>Plan</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBilling as $bill)
                        <tr>
                            <td>{{ $bill->member->user->name ?? '—' }}</td>
                            <td>{{ $bill->membershipPlan->name ?? '—' }}</td>
                            <td>₱{{ number_format($bill->amount, 2) }}</td>
                            <td>{{ $bill->due_date }}</td>
                            <td>
                                <span class="badge
                                    {{ $bill->status === 'Paid' ? 'bg-success' :
                                       ($bill->status === 'Overdue' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ $bill->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No billing logs yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                Pending Trainer Approvals
                <a href="{{ route('admin.trainers.index') }}" class="btn btn-sm btn-outline-danger">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Specialization</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingTrainerList as $trainer)
                        <tr>
                            <td>{{ $trainer->user->name }}</td>
                            <td>{{ $trainer->specialization ?? '—' }}</td>
                            <td>
                                <a href="{{ route('admin.trainers.show', $trainer->id) }}"
                                   class="btn btn-sm btn-outline-danger">Review</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No pending approvals.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Members per Plan — Bar Chart
const planCtx = document.getElementById('planChart').getContext('2d');
new Chart(planCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($plans->pluck('name')) !!},
        datasets: [{
            label: 'Members',
            data: {!! json_encode($plans->pluck('members_count')) !!},
            backgroundColor: ['#c0392b', '#e74c3c', '#a93226'],
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// Billing Breakdown — Doughnut Chart
const billCtx = document.getElementById('billingChart').getContext('2d');
new Chart(billCtx, {
    type: 'doughnut',
    data: {
        labels: ['Unpaid', 'Paid', 'Overdue'],
        datasets: [{
            data: [
                {{ $billingData['Unpaid'] }},
                {{ $billingData['Paid'] }},
                {{ $billingData['Overdue'] }}
            ],
            backgroundColor: ['#e74c3c', '#27ae60', '#e67e22'],
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
@endsection