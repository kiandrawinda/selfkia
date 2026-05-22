<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $date = $request->get('date', today()->toDateString());
        $selectedDate = Carbon::parse($date);

        $todos = $user->todos()
            ->whereDate('due_date', $selectedDate)
            ->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
            ->orderBy('is_completed')
            ->get();

        $total = $todos->count();
        $completed = $todos->where('is_completed', true)->count();
        $progress = $total > 0 ? round(($completed / $total) * 100) : 0;

        // Calendar dots (days in current month with todos)
        $todoDateCounts = $user->todos()
            ->whereYear('due_date', $selectedDate->year)
            ->whereMonth('due_date', $selectedDate->month)
            ->selectRaw('DATE(due_date) as date, COUNT(*) as total, SUM(is_completed) as done')
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        return view('todos.index', compact('todos', 'selectedDate', 'total', 'completed', 'progress', 'todoDateCounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:personal,work,health,study,other',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'required|date',
            'due_time' => 'nullable|date_format:H:i',
            'description' => 'nullable|string|max:500',
        ]);

        auth()->user()->todos()->create($request->only(['title', 'category', 'priority', 'due_date', 'due_time', 'description']));

        return redirect()->route('todos.index', ['date' => $request->due_date])->with('success', 'Task added! You got this 🌸');
    }

    public function toggle(Todo $todo)
    {
        $this->authorize('update', $todo);
        $todo->update(['is_completed' => !$todo->is_completed]);
        return back()->with('success', $todo->is_completed ? 'Task completed! Amazing! ✨' : 'Task uncompleted');
    }

    public function destroy(Todo $todo)
    {
        $this->authorize('delete', $todo);
        $date = $todo->due_date->toDateString();
        $todo->delete();
        return redirect()->route('todos.index', ['date' => $date])->with('success', 'Task deleted 🗑️');
    }
}