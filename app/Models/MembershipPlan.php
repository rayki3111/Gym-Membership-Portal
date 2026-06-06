<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPlan extends Model {
    protected $fillable = [
        'name', 'description', 'fee', 'duration_months', 'status'
    ];

    public function members() {
        return $this->hasMany(Member::class);
    }

    public function billingLogs() {
        return $this->hasMany(BillingLog::class);
    }

    public function trainers() {
        return $this->belongsToMany(Trainer::class, 'trainer_membership_plans');
    }
}