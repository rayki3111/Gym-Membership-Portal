<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use App\Models\Trainer;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller {

    public function showForm() {
        $plans = MembershipPlan::where('status', 'active')->get();
        return view('auth.register', compact('plans'));
    }

    public function register(Request $request) {
        $request->validate([
            'name'               => 'required|string|max:255',
            'email'              => 'required|email|unique:users,email',
            'password'           => 'required|min:6|confirmed',
            'role'               => 'required|in:member,trainer',
            'phone'              => 'nullable|string|max:20',
            'address'            => 'nullable|string|max:255',
            'birthdate'          => 'nullable|date',
            'membership_plan_id' => 'required_if:role,member|nullable|exists:membership_plans,id',
            'specialization'     => 'nullable|string|max:255',
            'license_image'      => 'required_if:role,trainer|nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => $request->role === 'trainer' ? 'pending' : 'active',
        ]);

        if ($request->role === 'member') {
            $plan  = MembershipPlan::findOrFail($request->membership_plan_id);
            $start = now();
            $end   = $start->copy()->addMonths($plan->duration_months);

            $member = Member::create([
                'user_id'            => $user->id,
                'membership_plan_id' => $plan->id,
                'phone'              => $request->phone,
                'birthdate'          => $request->birthdate,
                'address'            => $request->address,
                'membership_start'   => $start->toDateString(),
                'membership_end'     => $end->toDateString(),
                'status'             => 'active',
            ]);

            \App\Models\BillingLog::create([
                'member_id'          => $member->id,
                'membership_plan_id' => $plan->id,
                'amount'             => $plan->fee,
                'due_date'           => $start->copy()->addDays(7)->toDateString(),
                'status'             => 'Unpaid',
                'notes'              => 'Initial billing upon registration.',
            ]);
        }

        if ($request->role === 'trainer') {
            $path = $request->file('license_image')->store('licenses', 'public');

            Trainer::create([
                'user_id'        => $user->id,
                'phone'          => $request->phone,
                'specialization' => $request->specialization,
                'license_image'  => $path,
                'status'         => 'pending',
            ]);
        }

        if ($request->role === 'trainer') {
            return redirect()->route('login')
                ->with('success', 'Registration submitted. Please wait for admin approval.');
        }

        Auth::login($user);
        return redirect()->route('member.dashboard');
    }
}