<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'avatar', 'bio', 'streak_count', 'last_active_date'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_active_date' => 'date',
    ];

    public function todos() { return $this->hasMany(Todo::class); }
    public function monthlyPlans() { return $this->hasMany(MonthlyPlan::class); }
    public function monthlyGoals() { return $this->hasMany(MonthlyGoal::class); }
    public function wishlists() { return $this->hasMany(Wishlist::class); }
    public function journals() { return $this->hasMany(Journal::class); }
    public function habits() { return $this->hasMany(Habit::class); }
    public function habitLogs() { return $this->hasMany(HabitLog::class); }
    public function achievements() { return $this->hasMany(Achievement::class); }

    public function updateStreak(): void
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        if ($this->last_active_date === null) {
            $this->streak_count = 1;
        } elseif ($this->last_active_date->equalTo($today)) {
            return; // already counted today
        } elseif ($this->last_active_date->equalTo($yesterday)) {
            $this->streak_count += 1;
        } else {
            $this->streak_count = 1; // reset
        }

        $this->last_active_date = $today;
        $this->save();
    }

    public function getFirstNameAttribute(): string
    {
        return explode(' ', $this->name)[0];
    }
}