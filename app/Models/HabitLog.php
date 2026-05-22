<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HabitLog extends Model
{
    protected $fillable = ['habit_id', 'user_id', 'log_date', 'is_completed'];
    protected $casts = ['log_date' => 'date', 'is_completed' => 'boolean'];

    public function habit() { return $this->belongsTo(Habit::class); }
    public function user() { return $this->belongsTo(User::class); }
}