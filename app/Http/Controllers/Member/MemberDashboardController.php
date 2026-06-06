<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use App\Models\TrainerAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberDashboardController extends Controller {

    public function index() {
        $user   = Auth::user();
        $member = $user->member()->with([
            'membershipPlan',
            'billingLogs' => fn($q) => $q->latest(),
            'trainerAssignments.trainer.user',
        ])->first();

        $latestBill = $member?->billingLogs->first();

        $activeAssignment = $member?->trainerAssignments
            ->where('status', 'active')->first();

        $pendingRequest = $member?->trainerAssignments
            ->where('status', 'pending')->first();

        $assignedTrainerIds = $member?->trainerAssignments
            ->whereIn('status', ['active', 'pending'])
            ->pluck('trainer_id')->toArray() ?? [];

        $availableTrainers = Trainer::with('user')
            ->where('status', 'active')
            ->whereNotIn('id', $assignedTrainerIds)
            ->when($member->membership_plan_id, function ($q) use ($member) {
                $q->whereHas('membershipPlans', function ($q2) use ($member) {
                    $q2->where('membership_plan_id', $member->membership_plan_id);
                });
            })
            ->get();

        // Check if user has a pending trainer application
        $trainerPending = Trainer::where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        return view('member.dashboard', compact(
            'user', 'member', 'latestBill',
            'activeAssignment', 'pendingRequest',
            'availableTrainers', 'trainerPending'
        ));
    }

    public function requestTrainer(Request $request) {
        $request->validate([
            'trainer_id' => 'required|exists:trainers,id',
        ]);

        $user   = Auth::user();
        $member = $user->member;

        $existing = TrainerAssignment::where('member_id', $member->id)
            ->whereIn('status', ['pending', 'active'])
            ->first();

        if ($existing) {
            return back()->with('error', 'You already have an active or pending trainer assignment.');
        }

        TrainerAssignment::create([
            'member_id'  => $member->id,
            'trainer_id' => $request->trainer_id,
            'start_date' => now()->toDateString(),
            'end_date'   => now()->addMonth()->toDateString(),
            'status'     => 'pending',
        ]);

        return back()->with('success', 'Trainer request submitted. Waiting for admin approval.');
    }
}
