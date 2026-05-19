@extends('layouts.app')
@section('title', 'Trainer Profile')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-person-badge-fill text-danger"></i> Trainer Profile</h3>
    <a href="{{ route('admin.trainers.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header">Trainer Information</div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><th>Name</th><td>{{ $trainer->user->name }}</td></tr>
                    <tr><th>Email</th><td>{{ $trainer->user->email }}</td></tr>
                    <tr><th>Phone</th><td>{{ $trainer->phone ?? '—' }}</td></tr>
                    <tr><th>Specialization</th><td>{{ $trainer->specialization ?? '—' }}</td></tr>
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

                @if($trainer->status === 'pending')
                    <form method="POST" action="{{ route('admin.trainers.approve', $trainer->id) }}">
                        @csrf
                        <button class="btn btn-success w-100 mt-2">
                            <i class="bi bi-check-circle"></i> Approve Trainer
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-7">
        {{-- License Image --}}
        <div class="card mb-3">
            <div class="card-header">License / Proof of Certification</div>
            <div class="card-body text-center">
                @if($trainer->license_image)
                    <img src="{{ asset('storage/' . $trainer->license_image) }}"
                         alt="License"
                         class="img-fluid rounded"
                         style="max-height:320px; border: 2px solid #c0392b;">
                @else
                    <p class="text-muted">No license image uploaded.</p>
                @endif
            </div>
        </div>

        {{-- Assigned Members --}}
        <div class="card">
            <div class="card-header">Assigned Members</div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Member Name</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trainer->assignments as $a)
                        <tr>
                            <td>{{ $a->member->user->name ?? '—' }}</td>
                            <td>{{ $a->start_date ?? '—' }}</td>
                            <td>{{ $a->end_date ?? '—' }}</td>
                            <td><span class="badge bg-secondary">{{ ucfirst($a->status) }}</span></td>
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