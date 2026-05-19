@extends('layouts.app')
@section('title', 'Trainers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-person-badge-fill text-danger"></i> Trainers</h3>
</div>

{{-- Search + Filter --}}
<form method="GET" action="{{ route('admin.trainers.index') }}" class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small">Search by Name / Email</label>
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Filter by Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Active & Pending</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Only</option>
                <option value="active"  {{ request('status') === 'active'  ? 'selected' : '' }}>Active Only</option>
                <option value="deleted" {{ request('status') === 'deleted' ? 'selected' : '' }}>Deleted</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-danger w-100">
                <i class="bi bi-search"></i> Filter
            </button>
            <a href="{{ route('admin.trainers.index') }}" class="btn btn-sm btn-outline-secondary w-100">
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
                    <th>Specialization</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trainers as $trainer)
                <tr class="{{ $trainer->status === 'deleted' ? 'table-secondary text-muted' : '' }}">
                    <td>{{ $trainers->firstItem() + $loop->index }}</td>
                    <td>{{ $trainer->user->name ?? '—' }}</td>
                    <td>{{ $trainer->user->email ?? '—' }}</td>
                    <td>{{ $trainer->specialization ?? '—' }}</td>
                    <td>
                        <span class="badge
                            {{ $trainer->status === 'active'  ? 'bg-success' :
                               ($trainer->status === 'pending' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                            {{ ucfirst($trainer->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.trainers.show', $trainer->id) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye"></i>
                        </a>

                        @if($trainer->status === 'pending')
                            <form method="POST" action="{{ route('admin.trainers.approve', $trainer->id) }}"
                                  class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success">
                                    <i class="bi bi-check-lg"></i> Approve
                                </button>
                            </form>
                        @endif

                        @if($trainer->status !== 'deleted')
                            <a href="{{ route('admin.trainers.edit', $trainer->id) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.trainers.delete', $trainer->id) }}"
                                  class="d-inline" onsubmit="return confirm('Remove this trainer?')">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.trainers.restore', $trainer->id) }}"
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
                <tr><td colspan="6" class="text-center text-muted py-4">No trainers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $trainers->links() }}</div>
@endsection