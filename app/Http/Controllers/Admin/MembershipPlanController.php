<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;

class MembershipPlanController extends Controller {

    public function index() {
        $plans = MembershipPlan::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.plans.index', compact('plans'));
    }

    public function create() {
        return view('admin.plans.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'fee'             => 'required|numeric|min:0',
            'duration_months' => 'required|integer|min:1',
        ]);

        MembershipPlan::create([
            'name'            => $request->name,
            'description'     => $request->description,
            'fee'             => $request->fee,
            'duration_months' => $request->duration_months,
            'status'          => 'active',
        ]);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Membership plan created successfully.');
    }

    public function edit(MembershipPlan $plan) {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, MembershipPlan $plan) {
        $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'fee'             => 'required|numeric|min:0',
            'duration_months' => 'required|integer|min:1',
        ]);

        $plan->update([
            'name'            => $request->name,
            'description'     => $request->description,
            'fee'             => $request->fee,
            'duration_months' => $request->duration_months,
        ]);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Membership plan updated successfully.');
    }

    public function destroy(MembershipPlan $plan) {
        $plan->update(['status' => 'deleted']);
        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan removed successfully.');
    }

    public function restore($id) {
        $plan = MembershipPlan::findOrFail($id);
        $plan->update(['status' => 'active']);
        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan restored successfully.');
    }
}