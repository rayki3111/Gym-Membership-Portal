<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Trainer;
use App\Models\BillingLog;
use App\Models\TrainerAssignment;
use App\Models\MembershipPlan;

class DashboardController extends Controller {
    public function index() {
        // Summary counts
        $totalMembers   = Member::where('status', 'active')->count();
        $totalTrainers  = Trainer::where('status', 'active')->count();
        $pendingTrainers = Trainer::where('status', 'pending')->count();
        $unpaidBills    = BillingLog::where('status', 'Unpaid')->count();
        $paidBills      = BillingLog::where('status', 'Paid')->count();
        $overdueBills   = BillingLog::where('status', 'Overdue')->count();
        $totalRevenue   = BillingLog::where('status', 'Paid')->sum('amount');
        $activeAssignments = TrainerAssignment::where('status', 'active')->count();

        // Chart: members per plan
        $plans = MembershipPlan::withCount([
            'members' => fn($q) => $q->where('status', 'active')
        ])->where('status', 'active')->get();

        // Chart: billing breakdown
        $billingData = [
            'Unpaid'  => $unpaidBills,
            'Paid'    => $paidBills,
            'Overdue' => $overdueBills,
        ];

        // Recent billing logs
        $recentBilling = BillingLog::with(['member.user', 'membershipPlan'])
            ->latest()->take(5)->get();

        // Pending trainer approvals
        $pendingTrainerList = Trainer::with('user')
            ->where('status', 'pending')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMembers', 'totalTrainers', 'pendingTrainers',
            'unpaidBills', 'paidBills', 'overdueBills',
            'totalRevenue', 'activeAssignments',
            'plans', 'billingData',
            'recentBilling', 'pendingTrainerList'
        ));
    }
}