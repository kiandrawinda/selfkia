<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyGoal extends Model
{
    protected $fillable = ['user_id', 'year', 'month', 'goal', 'is_achieved'];
    protected $casts = ['is_achieved' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
}