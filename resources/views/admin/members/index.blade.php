@extends('layouts.app')
@section('title', 'Members')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-people-fill text-danger"></i> Members</h3>
    <a href="{{ route('admin.members.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-circle"></i> Add Member
    </a>
</div>

{{-- Search and Filter --}}
<form method="GET" action="{{ route('admin.members.index') }}" class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Search by Name / Email</label>
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Filter by Plan</label>
            <select name="plan_id" class="form-select form-select-sm">
                <option value="">All Plans</option>
                @foreach($plans as $plan)
                    <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                        {{ $plan->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Filter by Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Active Only</option>
                <option value="deleted" {{ request('status') === 'deleted' ? 'selected' : '' }}>Deleted</option>
                <option value="all"     {{ request('status') === 'all'     ? 'selected' : '' }}>All</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-danger w-100">
                <i class="bi bi-search"></i> Filter
            </button>
            <a href="{{ route('admin.members.index') }}" class="btn btn-sm btn-outline-secondary w-100">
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
                    <th>Name</th>
                    <th>Email</th>
                    <th>Plan</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr class="{{ $member->status === 'deleted' ? 'table-secondary text-muted' : '' }}">
                    <td>{{ $members->firstItem() + $loop->index }}</td>
                    <td>{{ $member->user->name ?? '—' }}</td>
                    <td>{{ $member->user->email ?? '—' }}</td>
                    <td>{{ $member->membershipPlan->name ?? '—' }}</td>
                    <td>{{ $member->membership_start ?? '—' }}</td>
                    <td>{{ $member->membership_end ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $member->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($member->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.members.show', $member->id) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye"></i>
                        </a>

                        @if($member->status === 'active')
                            <a href="{{ route('admin.members.edit', $member->id) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.members.delete', $member->id) }}"
                                  class="d-inline" onsubmit="return confirm('Remove this member?')">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.members.restore', $member->id) }}"
                                  class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No members found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $members->links() }}</div>
@endsection