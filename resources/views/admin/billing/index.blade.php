@extends('layouts.app')
@section('title', 'Billing Logs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-receipt text-danger"></i> Billing Logs</h3>
</div>

{{-- Search + Filter --}}
<form method="GET" action="{{ route('admin.billing.index') }}" class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small">Search by Member Name</label>
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Filter by Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <option value="Unpaid"  {{ request('status') === 'Unpaid'  ? 'selected' : '' }}>Unpaid</option>
                <option value="Paid"    {{ request('status') === 'Paid'    ? 'selected' : '' }}>Paid</option>
                <option value="Overdue" {{ request('status') === 'Overdue' ? 'selected' : '' }}>Overdue</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-danger w-100">
                <i class="bi bi-search"></i> Filter
            </button>
            <a href="{{ route('admin.billing.index') }}" class="btn btn-sm btn-outline-secondary w-100">
                Clear
            </a>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Member</th>
                    <th>Plan</th>
                    <th>Amount</th>
                    <th>Due Date</th>
                    <th>Paid Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bills as $bill)
                <tr>
                    <td>{{ $bills->firstItem() + $loop->index }}</td>
                    <td>{{ $bill->member->user->name ?? '—' }}</td>
                    <td>{{ $bill->membershipPlan->name ?? '—' }}</td>
                    <td>₱{{ number_format($bill->amount, 2) }}</td>
                    <td>{{ $bill->due_date }}</td>
                    <td>{{ $bill->paid_date ?? '—' }}</td>
                    <td>
                        <span class="badge
                            {{ $bill->status === 'Paid'    ? 'bg-success' :
                               ($bill->status === 'Overdue' ? 'bg-warning text-dark' : 'bg-danger') }}">
                            {{ $bill->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.billing.edit', $bill->id) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">No billing logs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $bills->links() }}</div>
@endsection