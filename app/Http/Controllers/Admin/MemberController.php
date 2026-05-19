<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use App\Models\MembershipPlan;
use App\Models\BillingLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller {

    public function index(Request $request) {
        $query = Member::with(['user', 'membershipPlan']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        // Filter by plan
        if ($request->filled('plan_id')) {
            $query->where('membership_plan_id', $request->plan_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', '!=', 'deleted');
        }

        $members = $query->latest()->paginate(10)->withQueryString();
        $plans   = MembershipPlan::where('status', 'active')->get();

        return view('admin.members.index', compact('members', 'plans'));
    }

    public function create() {
        $plans = MembershipPlan::where('status', 'active')->get();
        return view('admin.members.create', compact('plans'));
    }

    public function store(Request $request) {
        $request->validate([
            'name'               => 'required|string|max:255',
            'email'              => 'required|email|unique:users,email',
            'password'           => 'required|min:6',
            'membership_plan_id' => 'required|exists:membership_plans,id',
            'phone'              => 'nullable|string|max:20',
            'birthdate'          => 'nullable|date',
            'address'            => 'nullable|string|max:255',
            'membership_start'   => 'nullable|date',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'member',
            'status'   => 'active',
        ]);

        $plan  = MembershipPlan::findOrFail($request->membership_plan_id);
        $start = $request->membership_start ?? now()->toDateString();
        $end   = \Carbon\Carbon::parse($start)->addMonths($plan->duration_months)->toDateString();

        $member = Member::create([
            'user_id'            => $user->id,
            'membership_plan_id' => $plan->id,
            'phone'              => $request->phone,
            'birthdate'          => $request->birthdate,
            'address'            => $request->address,
            'membership_start'   => $start,
            'membership_end'     => $end,
            'status'             => 'active',
        ]);

        BillingLog::create([
            'member_id'          => $member->id,
            'membership_plan_id' => $plan->id,
            'amount'             => $plan->fee,
            'due_date'           => \Carbon\Carbon::parse($start)->addDays(7)->toDateString(),
            'status'             => 'Unpaid',
            'notes'              => 'Initial billing upon registration.',
        ]);

        return redirect()->route('admin.members.index')
            ->with('success', 'Member created successfully.');
    }

    public function show(Member $member) {
        $member->load(['user', 'membershipPlan', 'billingLogs', 'trainerAssignments.trainer.user']);
        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member) {
        $plans = MembershipPlan::where('status', 'active')->get();
        $member->load('user');
        return view('admin.members.edit', compact('member', 'plans'));
    }

    public function update(Request $request, Member $member) {
        $request->validate([
            'name'               => 'required|string|max:255',
            'email'              => 'required|email|unique:users,email,' . $member->user_id,
            'membership_plan_id' => 'required|exists:membership_plans,id',
            'phone'              => 'nullable|string|max:20',
            'birthdate'          => 'nullable|date',
            'address'            => 'nullable|string|max:255',
            'membership_start'   => 'nullable|date',
            'membership_end'     => 'nullable|date',
        ]);

        $member->user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        $member->update([
            'membership_plan_id' => $request->membership_plan_id,
            'phone'              => $request->phone,
            'birthdate'          => $request->birthdate,
            'address'            => $request->address,
            'membership_start'   => $request->membership_start,
            'membership_end'     => $request->membership_end,
        ]);

        return redirect()->route('admin.members.index')
            ->with('success', 'Member updated successfully.');
    }

    public function softDelete(Member $member) {
        $member->update(['status' => 'deleted']);
        $member->user->update(['status' => 'deleted']);
        return back()->with('success', 'Member removed successfully.');
    }

    public function restore(Member $member) {
        $member->update(['status' => 'active']);
        $member->user->update(['status' => 'active']);
        return back()->with('success', 'Member restored successfully.');
    }
}