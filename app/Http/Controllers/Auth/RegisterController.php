<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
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
            'phone'              => 'required|regex:/^09\d{9}$/|max:20',
            'birthdate'          => 'nullable|date',
            'membership_plan_id' => 'required|exists:membership_plans,id',
            'address_street'     => 'required|string|max:255',
            'address_unit'       => 'nullable|string|max:255',
            'address_subdivision'=> 'nullable|string|max:255',
            'address_city'       => 'required|string|max:255',
            'address_province'   => 'required|string|max:255',
            'address_zip'        => 'required|digits:4',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'member',
            'status'   => 'active',
        ]);

        $plan  = MembershipPlan::findOrFail($request->membership_plan_id);
        $start = now();
        $end   = $start->copy()->addMonths($plan->duration_months);

        $member = Member::create([
            'user_id'             => $user->id,
            'membership_plan_id'  => $plan->id,
            'phone'               => $request->phone,
            'birthdate'           => $request->birthdate,
            'address_street'      => $request->address_street,
            'address_unit'        => $request->address_unit,
            'address_subdivision' => $request->address_subdivision,
            'address_city'        => $request->address_city,
            'address_province'    => $request->address_province,
            'address_zip'         => $request->address_zip,
            'membership_start'    => $start->toDateString(),
            'membership_end'      => $end->toDateString(),
            'status'              => 'active',
        ]);

        \App\Models\BillingLog::create([
            'member_id'          => $member->id,
            'membership_plan_id' => $plan->id,
            'amount'             => $plan->fee,
            'due_date'           => $start->copy()->addDays(7)->toDateString(),
            'status'             => 'Unpaid',
            'notes'              => 'Initial billing upon registration.',
        ]);

        Auth::login($user);
        return redirect()->route('member.dashboard');
    }
}