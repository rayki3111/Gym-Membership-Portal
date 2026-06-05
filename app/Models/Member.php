<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model {
    protected $fillable = [
        'user_id', 'membership_plan_id', 'phone',
        'birthdate',
        'address_street', 'address_unit', 'address_subdivision',
        'address_city', 'address_province', 'address_zip',
        'membership_start', 'membership_end', 'status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function membershipPlan() {
        return $this->belongsTo(MembershipPlan::class);
    }

    public function billingLogs() {
        return $this->hasMany(BillingLog::class);
    }

    public function trainerAssignments() {
        return $this->hasMany(TrainerAssignment::class);
    }
}