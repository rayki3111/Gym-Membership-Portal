<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillingLog extends Model {
    protected $fillable = [
        'member_id', 'membership_plan_id', 'amount',
        'due_date', 'paid_date', 'status', 'notes'
    ];

    public function member() {
        return $this->belongsTo(Member::class);
    }

    public function membershipPlan() {
        return $this->belongsTo(MembershipPlan::class);
    }
}