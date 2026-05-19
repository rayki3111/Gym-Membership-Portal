<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TrainerDashboardController extends Controller {

    public function index() {
        $user    = Auth::user();
        $trainer = $user->trainer()->with([
            'assignments' => function ($q) {
                $q->where('status', '!=', 'deleted')
                  ->with('member.user', 'member.membershipPlan')
                  ->latest();
            }
        ])->first();

        $activeCount    = $trainer?->assignments->where('status', 'active')->count()    ?? 0;
        $pendingCount   = $trainer?->assignments->where('status', 'pending')->count()   ?? 0;
        $completedCount = $trainer?->assignments->where('status', 'completed')->count() ?? 0;

        return view('trainer.dashboard', compact(
            'user', 'trainer', 'activeCount', 'pendingCount', 'completedCount'
        ));
    }
}