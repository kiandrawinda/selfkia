<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JournalController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $date = $request->get('date', today()->toDateString());
        $selectedDate = Carbon::parse($date);

        $journal = $user->journals()->whereDate('journal_date', $selectedDate)->first();
        $habits = $user->habits()->where('is_active', true)->get();

        // Recent journals for list
        $recentJournals = $user->journals()->orderByDesc('journal_date')->limit(10)->get();

        // Mood history (last 30 days)
        $moodHistory = $user->journals()
            ->where('journal_date', '>=', now()->subDays(30))
            ->orderBy('journal_date')
            ->get();

        return view('journal.index', compact('journal', 'selectedDate', 'habits', 'recentJournals', 'moodHistory'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'journal_date' => 'required|date',
            'mood_score' => 'required|integer|min:1|max:5',
            'mood_label' => 'nullable|string|in:awful,bad,okay,good,great',
            'gratitude' => 'nullable|string|max:1000',
            'lesson_learned' => 'nullable|string|max:1000',
            'affirmation' => 'nullable|string|max:500',
            'free_write' => 'nullable|string|max:3000',
            'highlight_of_day' => 'nullable|string|max:255',
        ]);

        $user = auth()->user();

        $journal = $user->journals()->updateOrCreate(
            ['journal_date' => $request->journal_date],
            $request->only(['mood_score', 'mood_label', 'gratitude', 'lesson_learned', 'affirmation', 'free_write', 'highlight_of_day'])
        );

        // Handle habit logs
        if ($request->has('habits')) {
            foreach ($request->habits as $habitId => $completed) {
                HabitLog::updateOrCreate(
                    ['habit_id' => $habitId, 'user_id' => $user->id, 'log_date' => $request->journal_date],
                    ['is_completed' => $completed == '1']
                );
            }
        }

        $user->updateStreak();
        Achievement::checkAndAward($user);

        return redirect()->route('journal.index', ['date' => $request->journal_date])
            ->with('success', 'Journal saved! Keep reflecting 💕');
    }

    public function toggleHabit(Request $request)
    {
        $request->validate(['habit_id' => 'required|exists:habits,id', 'date' => 'required|date']);
        $user = auth()->user();
        $habit = Habit::where('id', $request->habit_id)->where('user_id', $user->id)->firstOrFail();

        $log = HabitLog::firstOrCreate(
            ['habit_id' => $habit->id, 'user_id' => $user->id, 'log_date' => $request->date],
            ['is_completed' => false]
        );
        $log->update(['is_completed' => !$log->is_completed]);

        return response()->json(['completed' => $log->is_completed]);
    }

    public function storeHabit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|string|max:5',
            'color' => 'nullable|string',
        ]);

        auth()->user()->habits()->create([
            'name' => $request->name,
            'icon' => $request->icon ?? '⭐',
            'color' => $request->color ?? '#f472b6',
        ]);

        return back()->with('success', 'Habit added! Build that streak! 🔥');
    }
}