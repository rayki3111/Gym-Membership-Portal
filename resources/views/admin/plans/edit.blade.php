@extends('layouts.app')
@section('title', 'Edit Plan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-pencil text-danger"></i> Edit Plan</h3>
    <a href="{{ route('admin.plans.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card" style="max-width:560px;">
    <div class="card-header">Edit: {{ $plan->name }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.plans.update', $plan->id) }}">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Plan Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $plan->name) }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $plan->description) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Monthly Fee (₱)</label>
                    <input type="number" name="fee" step="0.01" min="0"
                           class="form-control @error('fee') is-invalid @enderror"
                           value="{{ old('fee', $plan->fee) }}">
                    @error('fee') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Duration (months)</label>
                    <input type="number" name="duration_months" min="1"
                           class="form-control @error('duration_months') is-invalid @enderror"
                           value="{{ old('duration_months', $plan->duration_months) }}">
                    @error('duration_months') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-danger w-100">
                <i class="bi bi-save"></i> Update Plan
            </button>
        </form>
    </div>
</div>
@endsection