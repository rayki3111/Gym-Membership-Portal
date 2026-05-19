<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BillingLog;
use App\Models\Member;
use Illuminate\Http\Request;

class BillingController extends Controller {

    public function index(Request $request) {
        $query = BillingLog::with(['member.user', 'membershipPlan']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member.user', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bills = $query->latest()->paginate(15)->withQueryString();
        return view('admin.billing.index', compact('bills'));
    }

    public function edit(BillingLog $billing) {
        $billing->load(['member.user', 'membershipPlan']);
        return view('admin.billing.edit', compact('billing'));
    }

    public function update(Request $request, BillingLog $billing) {
        $request->validate([
            'status'    => 'required|in:Unpaid,Paid,Overdue',
            'paid_date' => 'nullable|date',
            'notes'     => 'nullable|string|max:255',
            'amount'    => 'required|numeric|min:0',
            'due_date'  => 'required|date',
        ]);

        $billing->update([
            'status'    => $request->status,
            'paid_date' => $request->status === 'Paid' ? ($request->paid_date ?? now()->toDateString()) : null,
            'notes'     => $request->notes,
            'amount'    => $request->amount,
            'due_date'  => $request->due_date,
        ]);

        return redirect()->route('admin.billing.index')
            ->with('success', 'Billing log updated successfully.');
    }
}