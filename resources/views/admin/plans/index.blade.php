@extends('layouts.app')
@section('title', 'Membership Plans')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-card-list text-danger"></i> Membership Plans</h3>
    <a href="{{ route('admin.plans.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-circle"></i> Add Plan
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Fee</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plans as $plan)
                <tr class="{{ $plan->status === 'deleted' ? 'table-secondary text-muted' : '' }}">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $plan->name }}</td>
                    <td>{{ $plan->description ?? '—' }}</td>
                    <td>₱{{ number_format($plan->fee, 2) }}</td>
                    <td>{{ $plan->duration_months }} month(s)</td>
                    <td>
                        <span class="badge {{ $plan->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($plan->status) }}
                        </span>
                    </td>
                    <td>
                        @if($plan->status === 'active')
                            <a href="{{ route('admin.plans.edit', $plan->id) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('admin.plans.destroy', $plan->id) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Remove this plan?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.plans.restore', $plan->id) }}"
                                  class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-arrow-counterclockwise"></i> Restore
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No plans found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $plans->links() }}</div>
@endsection