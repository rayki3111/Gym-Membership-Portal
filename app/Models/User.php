<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'status'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function member() {
        return $this->hasOne(Member::class);
    }

    public function trainer() {
        return $this->hasOne(Trainer::class);
    }
}