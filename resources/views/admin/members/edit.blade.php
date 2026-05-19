@extends('layouts.app')
@section('title', 'Edit Member')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-pencil text-danger"></i> Edit Member</h3>
    <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-header">Editing: {{ $member->user->name }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.members.update', $member->id) }}">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $member->user->name) }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $member->user->email) }}">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Membership Plan</label>
                <select name="membership_plan_id" class="form-select @error('membership_plan_id') is-invalid @enderror">
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}"
                            {{ old('membership_plan_id', $member->membership_plan_id) == $plan->id ? 'selected' : '' }}>
                            {{ $plan->name }} — ₱{{ number_format($plan->fee, 2) }}
                        </option>
                    @endforeach
                </select>
                @error('membership_plan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control"
                       value="{{ old('phone', $member->phone) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Birthdate</label>
                <input type="date" name="birthdate" class="form-control"
                       value="{{ old('birthdate', $member->birthdate) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control"
                       value="{{ old('address', $member->address) }}">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Membership Start</label>
                    <input type="date" name="membership_start" class="form-control"
                           value="{{ old('membership_start', $member->membership_start) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Membership End</label>
                    <input type="date" name="membership_end" class="form-control"
                           value="{{ old('membership_end', $member->membership_end) }}">
                </div>
            </div>

            <button type="submit" class="btn btn-danger w-100">
                <i class="bi bi-save"></i> Update Member
            </button>
        </form>
    </div>
</div>
@endsection