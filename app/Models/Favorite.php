<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = ['user_id', 'motor_id'];

    public function motor() {
        return $this->belongsTo(Motor::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
