@extends('layouts.app')
@section('title', 'Edit Billing Log')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-pencil text-danger"></i> Edit Billing Log</h3>
    <a href="{{ route('admin.billing.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card" style="max-width:560px;">
    <div class="card-header">
        Billing for: <strong>{{ $billing->member->user->name ?? '—' }}</strong>
    </div>
    <div class="card-body">

        {{-- Read-only info --}}
        <div class="mb-3 p-3 rounded" style="background:#f8f9fa; border:1px solid #dee2e6;">
            <div class="row">
                <div class="col-6">
                    <small class="text-muted">Plan</small>
                    <div class="fw-bold">{{ $billing->membershipPlan->name ?? '—' }}</div>
                </div>
                <div class="col-6">
                    <small class="text-muted">Member</small>
                    <div class="fw-bold">{{ $billing->member->user->name ?? '—' }}</div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.billing.update', $billing->id) }}">
            @csrf @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Amount (₱)</label>
                    <input type="number" name="amount" step="0.01" min="0"
                           class="form-control @error('amount') is-invalid @enderror"
                           value="{{ old('amount', $billing->amount) }}">
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date"
                           class="form-control @error('due_date') is-invalid @enderror"
                           value="{{ old('due_date', $billing->due_date) }}">
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Payment Status</label>
                <select name="status" id="statusSelect" class="form-select">
                    @foreach(['Unpaid','Paid','Overdue'] as $s)
                        <option value="{{ $s }}"
                            {{ old('status', $billing->status) === $s ? 'selected' : '' }}>
                            {{ $s }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3" id="paidDateField"
                 style="{{ old('status', $billing->status) === 'Paid' ? '' : 'display:none;' }}">
                <label class="form-label">Date Paid</label>
                <input type="date" name="paid_date" class="form-control"
                       value="{{ old('paid_date', $billing->paid_date ?? now()->toDateString()) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Notes</label>
                <input type="text" name="notes" class="form-control"
                       placeholder="Optional notes..."
                       value="{{ old('notes', $billing->notes) }}">
            </div>

            <button type="submit" class="btn btn-danger w-100">
                <i class="bi bi-save"></i> Update Billing Log
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const statusSelect  = document.getElementById('statusSelect');
    const paidDateField = document.getElementById('paidDateField');

    statusSelect.addEventListener('change', function () {
        paidDateField.style.display = this.value === 'Paid' ? 'block' : 'none';
    });
</script>
@endsection