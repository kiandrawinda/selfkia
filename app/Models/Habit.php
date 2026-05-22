<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
    protected $fillable = ['user_id', 'name', 'icon', 'color', 'frequency', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
    public function logs() { return $this->hasMany(HabitLog::class); }

    public function isCompletedToday(): bool
    {
        return $this->logs()->whereDate('log_date', today())->where('is_completed', true)->exists();
    }

    public function getMonthlyProgress(): int
    {
        $total = now()->daysInMonth;
        $completed = $this->logs()
            ->whereYear('log_date', now()->year)
            ->whereMonth('log_date', now()->month)
            ->where('is_completed', true)
            ->count();
        return $total > 0 ? round(($completed / $total) * 100) : 0;
    }
}