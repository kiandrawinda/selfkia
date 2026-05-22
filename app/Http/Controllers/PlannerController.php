<?php

namespace App\Http\Controllers;

use App\Models\MonthlyPlan;
use App\Models\MonthlyGoal;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PlannerController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $currentMonth = Carbon::create($year, $month, 1);
        $plans = $user->monthlyPlans()
            ->where('year', $year)
            ->where('month', $month)
            ->orderBy('event_date')
            ->get()
            ->groupBy(fn($p) => $p->event_date->format('Y-m-d'));

        $goals = $user->monthlyGoals()
            ->where('year', $year)
            ->where('month', $month)
            ->get();

        $goalsTotal = $goals->count();
        $goalsAchieved = $goals->where('is_achieved', true)->count();
        $goalsProgress = $goalsTotal > 0 ? round(($goalsAchieved / $goalsTotal) * 100) : 0;

        return view('planner.index', compact('plans', 'goals', 'currentMonth', 'year', 'month', 'goalsProgress', 'goalsTotal', 'goalsAchieved'));
    }

    public function storePlan(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'event_date' => 'required|date',
            'type' => 'required|in:event,reminder,appointment',
            'color' => 'nullable|string',
            'description' => 'nullable|string|max:500',
        ]);

        $date = Carbon::parse($request->event_date);
        auth()->user()->monthlyPlans()->create([
            'title' => $request->title,
            'event_date' => $request->event_date,
            'type' => $request->type,
            'color' => $request->color ?? '#f472b6',
            'description' => $request->description,
            'year' => $date->year,
            'month' => $date->month,
        ]);

        return redirect()->route('planner.index', ['year' => $date->year, 'month' => $date->month])
            ->with('success', 'Event added! 📅');
    }

    public function destroyPlan(MonthlyPlan $plan)
    {
        $this->authorize('delete', $plan);
        $plan->delete();
        return back()->with('success', 'Event removed');
    }

    public function storeGoal(Request $request)
    {
        $request->validate([
            'goal' => 'required|string|max:255',
            'year' => 'required|integer',
            'month' => 'required|integer|min:1|max:12',
        ]);

        auth()->user()->monthlyGoals()->create($request->only(['goal', 'year', 'month']));
        return redirect()->route('planner.index', ['year' => $request->year, 'month' => $request->month])
            ->with('success', 'Goal added! Go for it! 🎯');
    }

    public function toggleGoal(MonthlyGoal $goal)
    {
        $this->authorize('update', $goal);
        $goal->update(['is_achieved' => !$goal->is_achieved]);
        return back()->with('success', $goal->is_achieved ? '🎉 Goal achieved!' : 'Keep going!');
    }

    public function destroyGoal(MonthlyGoal $goal)
    {
        $this->authorize('delete', $goal);
        $goal->delete();
        return back()->with('success', 'Goal removed');
    }
}