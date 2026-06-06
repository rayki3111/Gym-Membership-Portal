@extends('layouts.app')
@section('title', 'Edit Trainer')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-pencil text-danger"></i> Edit Trainer</h3>
    <a href="{{ route('admin.trainers.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>
<div class="card" style="max-width:560px;">
    <div class="card-header">Editing: {{ $trainer->user->name }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.trainers.update', $trainer->id) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $trainer->user->name) }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $trainer->user->email) }}">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control"
                       value="{{ old('phone', $trainer->phone) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Specialization</label>
                <input type="text" name="specialization" class="form-control"
                       value="{{ old('specialization', $trainer->specialization) }}">
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Eligible Membership Plans</label>
                <div class="text-muted small mb-2">Select which plans this trainer can handle.</div>
                @foreach($plans as $plan)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox"
                           name="membership_plan_ids[]"
                           value="{{ $plan->id }}"
                           id="plan_{{ $plan->id }}"
                           {{ $trainer->membershipPlans->contains($plan->id) ? 'checked' : '' }}>
                    <label class="form-check-label" for="plan_{{ $plan->id }}">
                        {{ $plan->name }} -- P{{ number_format($plan->fee, 2) }}/mo
                    </label>
                </div>
                @endforeach
                @error('membership_plan_ids')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-danger w-100">
                <i class="bi bi-save"></i> Update Trainer
            </button>
        </form>
    </div>
</div>
@endsection
