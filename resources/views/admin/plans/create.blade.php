@extends('layouts.app')
@section('title', 'Add Plan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-plus-circle text-danger"></i> Add Membership Plan</h3>
    <a href="{{ route('admin.plans.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card" style="max-width:560px;">
    <div class="card-header">Plan Details</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.plans.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Plan Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="e.g. Basic, VIP, Annual">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"
                          placeholder="What's included in this plan?">{{ old('description') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Monthly Fee (₱)</label>
                    <input type="number" name="fee" step="0.01" min="0"
                           class="form-control @error('fee') is-invalid @enderror"
                           value="{{ old('fee') }}">
                    @error('fee') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Duration (months)</label>
                    <input type="number" name="duration_months" min="1"
                           class="form-control @error('duration_months') is-invalid @enderror"
                           value="{{ old('duration_months', 1) }}">
                    @error('duration_months') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-danger w-100">
                <i class="bi bi-save"></i> Save Plan
            </button>
        </form>
    </div>
</div>
@endsection