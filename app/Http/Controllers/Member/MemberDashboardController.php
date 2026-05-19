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

        // Latest billing log
        $latestBill = $member?->billingLogs->first();

        // Current active assignment
        $activeAssignment = $member?->trainerAssignments
            ->where('status', 'active')
            ->first();

        // Pending assignment request
        $pendingRequest = $member?->trainerAssignments
            ->where('status', 'pending')
            ->first();

        // Available trainers for request (only active, not already assigned)
        $assignedTrainerIds = $member?->trainerAssignments
            ->whereIn('status', ['active', 'pending'])
            ->pluck('trainer_id')
            ->toArray() ?? [];

        $availableTrainers = Trainer::with('user')
            ->where('status', 'active')
            ->whereNotIn('id', $assignedTrainerIds)
            ->get();

        return view('member.dashboard', compact(
            'user', 'member', 'latestBill',
            'activeAssignment', 'pendingRequest', 'availableTrainers'
        ));
    }

    public function requestTrainer(Request $request) {
        $request->validate([
            'trainer_id' => 'required|exists:trainers,id',
        ]);

        $user   = Auth::user();
        $member = $user->member;

        // Prevent duplicate pending/active requests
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