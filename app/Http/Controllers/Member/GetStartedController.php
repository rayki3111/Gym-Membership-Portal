<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use App\Models\Trainer;
use App\Models\BillingLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GetStartedController extends Controller {

    // Show the "Get Started" choice page
    public function index() {
        return view('member.getstarted');
    }

    // Show plan selection page
    public function choosePlan() {
        $plans = MembershipPlan::where('status', 'active')->get();
        return view('member.choose-plan', compact('plans'));
    }

    // Save selected plan
    public function savePlan(Request $request) {
        $request->validate([
            'membership_plan_id' => 'required|exists:membership_plans,id',
        ]);

        $member = Auth::user()->member;
        $plan   = MembershipPlan::findOrFail($request->membership_plan_id);
        $start  = now();
        $end    = $start->copy()->addMonths($plan->duration_months);

        $member->update([
            'membership_plan_id' => $plan->id,
            'membership_start'   => $start->toDateString(),
            'membership_end'     => $end->toDateString(),
        ]);

        BillingLog::create([
            'member_id'          => $member->id,
            'membership_plan_id' => $plan->id,
            'amount'             => $plan->fee,
            'due_date'           => $start->copy()->addDays(7)->toDateString(),
            'status'             => 'Unpaid',
            'notes'              => 'Initial billing upon plan selection.',
        ]);

        return redirect()->route('member.dashboard')
            ->with('success', 'Membership plan selected successfully!');
    }

    // Show trainer application form
    public function applyTrainer() {
        return view('member.apply-trainer');
    }

    // Save trainer application
    public function submitTrainer(Request $request) {
        $request->validate([
            'specialization' => 'required|string|max:255',
            'license_image'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $path = $request->file('license_image')->store('licenses', 'public');

        \App\Models\Trainer::create([
            'user_id'        => $user->id,
            'phone'          => $user->member->phone,
            'specialization' => $request->specialization,
            'license_image'  => $path,
            'status'         => 'pending',
        ]);

        $user->update(['status' => 'pending']);

        return redirect()->route('member.dashboard')
            ->with('success', 'Trainer application submitted. Please wait for admin approval.');
    }
}