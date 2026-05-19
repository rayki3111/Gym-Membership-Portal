@extends('layouts.app')
@section('title', 'New Assignment')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-plus-circle text-danger"></i> New Trainer Assignment</h3>
    <a href="{{ route('admin.assignments.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card" style="max-width:580px;">
    <div class="card-header">Assignment Details</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.assignments.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Member</label>
                <select name="member_id"
                        class="form-select @error('member_id') is-invalid @enderror">
                    <option value="">-- Select Member --</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}"
                            {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->user->name ?? '—' }}
                        </option>
                    @endforeach
                </select>
                @error('member_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Trainer</label>
                <select name="trainer_id"
                        class="form-select @error('trainer_id') is-invalid @enderror">
                    <option value="">-- Select Trainer --</option>
                    @foreach($trainers as $trainer)
                        <option value="{{ $trainer->id }}"
                            {{ old('trainer_id') == $trainer->id ? 'selected' : '' }}>
                            {{ $trainer->user->name ?? '—' }}
                            @if($trainer->specialization)
                                — {{ $trainer->specialization }}
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('trainer_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date"
                           class="form-control @error('start_date') is-invalid @enderror"
                           value="{{ old('start_date', now()->toDateString()) }}">
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date"
                           class="form-control @error('end_date') is-invalid @enderror"
                           value="{{ old('end_date') }}">
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="pending"   {{ old('status') === 'pending'   ? 'selected' : '' }}>Pending</option>
                    <option value="active"    {{ old('status') === 'active'    ? 'selected' : '' }}>Active</option>
                    <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <button type="submit" class="btn btn-danger w-100">
                <i class="bi bi-save"></i> Save Assignment
            </button>
        </form>
    </div>
</div>
@endsection