<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainerAssignment extends Model {
    protected $fillable = [
        'member_id', 'trainer_id', 'start_date', 'end_date', 'status'
    ];

    public function member() {
        return $this->belongsTo(Member::class);
    }

    public function trainer() {
        return $this->belongsTo(Trainer::class);
    }
}