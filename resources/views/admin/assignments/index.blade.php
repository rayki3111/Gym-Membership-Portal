@extends('layouts.app')
@section('title', 'Trainer Assignments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-link-45deg text-danger"></i> Trainer Assignments</h3>
    <a href="{{ route('admin.assignments.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-circle"></i> New Assignment
    </a>
</div>

{{-- Search + Filter --}}
<form method="GET" action="{{ route('admin.assignments.index') }}" class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small">Search by Member or Trainer Name</label>
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Filter by Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Active</option>
                <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Pending</option>
                <option value="active"    {{ request('status') === 'active'    ? 'selected' : '' }}>Active</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="deleted"   {{ request('status') === 'deleted'   ? 'selected' : '' }}>Deleted</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-danger w-100">
                <i class="bi bi-search"></i> Filter
            </button>
            <a href="{{ route('admin.assignments.index') }}" class="btn btn-sm btn-outline-secondary w-100">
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
                    <th>Trainer</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $assignment)
                <tr class="{{ $assignment->status === 'deleted' ? 'table-secondary text-muted' : '' }}">
                    <td>{{ $assignments->firstItem() + $loop->index }}</td>
                    <td>{{ $assignment->member->user->name ?? '—' }}</td>
                    <td>{{ $assignment->trainer->user->name ?? '—' }}</td>
                    <td>{{ $assignment->start_date ?? '—' }}</td>
                    <td>{{ $assignment->end_date ?? '—' }}</td>
                    <td>
                        <span class="badge
                            {{ $assignment->status === 'active'    ? 'bg-success' :
                               ($assignment->status === 'pending'   ? 'bg-warning text-dark' :
                               ($assignment->status === 'completed' ? 'bg-info text-dark' : 'bg-secondary')) }}">
                            {{ ucfirst($assignment->status) }}
                        </span>
                    </td>
                    <td>
                        @if($assignment->status !== 'deleted')
                            <a href="{{ route('admin.assignments.edit', $assignment->id) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form method="POST"
                                  action="{{ route('admin.assignments.delete', $assignment->id) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Remove this assignment?')">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @else
                            <span class="text-muted small">Removed</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No assignments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $assignments->links() }}</div>
@endsection