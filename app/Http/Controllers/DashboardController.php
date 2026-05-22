<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $user->updateStreak();

        $today = today();
        $todayTodos = $user->todos()->whereDate('due_date', $today)->orderBy('priority', 'desc')->get();
        $totalToday = $todayTodos->count();
        $completedToday = $todayTodos->where('is_completed', true)->count();
        $progressPercent = $totalToday > 0 ? round(($completedToday / $totalToday) * 100) : 0;

        // Upcoming todos (next 7 days)
        $upcomingTodos = $user->todos()
            ->whereDate('due_date', '>', $today)
            ->whereDate('due_date', '<=', $today->copy()->addDays(7))
            ->where('is_completed', false)
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        // Wishlist preview
        $wishlists = $user->wishlists()
            ->where('year', now()->year)
            ->orderBy('status')
            ->limit(4)
            ->get();

        // Mood chart (last 7 days)
        $moodData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $journal = $user->journals()->whereDate('journal_date', $date)->first();
            $moodData[] = [
                'date' => $date->format('D'),
                'score' => $journal?->mood_score ?? 0,
            ];
        }

        // Today's journal
        $todayJournal = $user->journals()->whereDate('journal_date', $today)->first();

        // Habits
        $habits = $user->habits()->where('is_active', true)->get();

        // Achievements
        Achievement::checkAndAward($user);
        $latestAchievements = $user->achievements()->latest('earned_at')->limit(3)->get();

        // Quote of the day
        $quotes = [
            ["quote" => "Bloom where you are planted.", "author" => "Mary Engelbreit"],
            ["quote" => "She believed she could, so she did.", "author" => "R.S. Grey"],
            ["quote" => "Be your own kind of beautiful.", "author" => "Unknown"],
            ["quote" => "In the middle of every difficulty lies opportunity.", "author" => "Einstein"],
            ["quote" => "You are enough, just as you are.", "author" => "Megan Markle"],
            ["quote" => "Start where you are. Use what you have. Do what you can.", "author" => "Arthur Ashe"],
            ["quote" => "Dream big, work hard, stay focused, and surround yourself with good people.", "author" => "Unknown"],
        ];
        $quote = $quotes[now()->dayOfYear % count($quotes)];

        return view('dashboard.index', compact(
            'user', 'todayTodos', 'totalToday', 'completedToday', 'progressPercent',
            'upcomingTodos', 'wishlists', 'moodData', 'todayJournal', 'habits',
            'latestAchievements', 'quote'
        ));
    }
}