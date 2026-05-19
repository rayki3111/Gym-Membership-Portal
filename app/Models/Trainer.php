<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainer extends Model {
    protected $fillable = [
        'user_id', 'phone', 'specialization', 'license_image', 'status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function assignments() {
        return $this->hasMany(TrainerAssignment::class);
    }
}