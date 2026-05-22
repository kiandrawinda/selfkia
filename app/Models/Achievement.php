<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = ['user_id', 'badge_name', 'badge_icon', 'badge_description', 'earned_at'];
    protected $casts = ['earned_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }

    public static function checkAndAward(User $user): void
    {
        $badges = [];

        // First journal
        if ($user->journals()->count() === 1) {
            $badges[] = ['name' => 'First Entry', 'icon' => '📖', 'desc' => 'Wrote your first journal!'];
        }
        // 7-day streak
        if ($user->streak_count >= 7) {
            $badges[] = ['name' => 'Week Warrior', 'icon' => '🔥', 'desc' => '7-day streak achieved!'];
        }
        // 5 todos completed today
        $todayDone = $user->todos()->whereDate('due_date', today())->where('is_completed', true)->count();
        if ($todayDone >= 5) {
            $badges[] = ['name' => 'Productivity Queen', 'icon' => '👑', 'desc' => 'Completed 5 tasks today!'];
        }
        // First wishlist achieved
        if ($user->wishlists()->where('status', 'achieved')->count() === 1) {
            $badges[] = ['name' => 'Dream Achiever', 'icon' => '✨', 'desc' => 'Achieved your first wish!'];
        }

        foreach ($badges as $badge) {
            $exists = $user->achievements()->where('badge_name', $badge['name'])->exists();
            if (!$exists) {
                $user->achievements()->create([
                    'badge_name' => $badge['name'],
                    'badge_icon' => $badge['icon'],
                    'badge_description' => $badge['desc'],
                    'earned_at' => now(),
                ]);
            }
        }
    }
}