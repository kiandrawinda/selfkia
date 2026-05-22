@extends('layouts.app')
@section('title', 'Daily To-Do')
@section('page-title', 'Daily To-Do')

@section('content')
<div class="space-y-6 animate-fade-in" x-data="{ showForm: false }">

    <!-- Date navigation -->
    <div class="card">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex items-center gap-2">
                <a href="{{ route('todos.index', ['date' => $selectedDate->copy()->subDay()->toDateString()]) }}"
                   class="p-2 rounded-xl hover:bg-pink-50 text-pink-500">
                    ←
                </a>
                <div class="text-center">
                    <h3 class="font-display text-xl text-pink-800">{{ $selectedDate->format('l') }}</h3>
                    <p class="text-pink-400 text-sm">{{ $selectedDate->format('d F Y') }}</p>
                </div>
                <a href="{{ route('todos.index', ['date' => $selectedDate->copy()->addDay()->toDateString()]) }}"
                   class="p-2 rounded-xl hover:bg-pink-50 text-pink-500">
                    →
                </a>
            </div>
            <div class="sm:ml-auto flex items-center gap-3">
                <input type="date" value="{{ $selectedDate->toDateString() }}"
                       class="input-field text-sm py-2 w-auto"
                       onchange="window.location.href='{{ route('todos.index') }}?date='+this.value">
                @if(!$selectedDate->isToday())
                    <a href="{{ route('todos.index') }}" class="btn-secondary text-sm py-2">Today</a>
                @endif
                <button @click="showForm = !showForm" class="btn-primary text-sm py-2">
                    + Add Task
                </button>
            </div>
        </div>

        <!-- Progress -->
        @if($total > 0)
            <div class="mt-4">
                <div class="flex justify-between text-sm text-pink-500 mb-1.5">
                    <span>{{ $completed }}/{{ $total }} tasks completed</span>
                    <span class="font-semibold">{{ $progress }}%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $progress }}%"></div>
                </div>
            </div>
        @endif
    </div>

    <!-- Add task form -->
    <div x-show="showForm" x-transition class="card border-pink-200">
        <h3 class="font-display text-lg text-pink-800 mb-4">Add New Task 🌸</h3>
        <form action="{{ route('todos.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="input-label">Task Title *</label>
                    <input type="text" name="title" placeholder="What do you need to do?" class="input-field" required value="{{ old('title') }}">
                </div>
                <div>
                    <label class="input-label">Category</label>
                    <select name="category" class="input-field">
                        <option value="personal">💕 Personal</option>
                        <option value="work">💼 Work</option>
                        <option value="health">🌿 Health</option>
                        <option value="study">📚 Study</option>
                        <option value="other">⭐ Other</option>
                    </select>
                </div>
                <div>
                    <label class="input-label">Priority</label>
                    <select name="priority" class="input-field">
                        <option value="medium">Medium</option>
                        <option value="high">High 🔥</option>
                        <option value="low">Low</option>
                    </select>
                </div>
                <div>
                    <label class="input-label">Due Date *</label>
                    <input type="date" name="due_date" value="{{ $selectedDate->toDateString() }}" class="input-field" required>
                </div>
                <div>
                    <label class="input-label">Due Time (optional)</label>
                    <input type="time" name="due_time" class="input-field" value="{{ old('due_time') }}">
                </div>
                <div class="sm:col-span-2">
                    <label class="input-label">Note (optional)</label>
                    <textarea name="description" rows="2" placeholder="Any additional notes..." class="input-field resize-none">{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Add Task ✨</button>
                <button type="button" @click="showForm = false" class="btn-secondary">Cancel</button>
            </div>
        </form>
    </div>

    <!-- Tasks list -->
    <div class="card">
        @if($todos->isEmpty())
            <div class="text-center py-16">
                <div class="text-5xl mb-4">🌸</div>
                <h3 class="font-display text-xl text-pink-600 mb-2">No tasks for this day</h3>
                <p class="text-pink-400 text-sm">Click "Add Task" to get started!</p>
            </div>
        @else
            <!-- Group by priority -->
            @foreach([['high','🔥 High Priority', 'bg-rose-50 border-rose-200'], ['medium','⭐ Medium', 'bg-amber-50 border-amber-200'], ['low','🌿 Low Priority', 'bg-green-50 border-green-200']] as [$prio, $label, $classes])
                @php $group = $todos->where('priority', $prio); @endphp
                @if($group->isNotEmpty())
                    <div class="mb-6">
                        <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">{{ $label }}</h4>
                        <div class="space-y-2">
                            @foreach($group as $todo)
                                <div class="task-item flex items-start gap-3 p-4 rounded-2xl border {{ $classes }} group transition-all">
                                    <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="flex-shrink-0 mt-0.5">
                                        @csrf @method('PATCH')
                                        <button type="submit" 
                                                class="w-5 h-5 rounded-lg border-2 {{ $todo->is_completed ? 'bg-pink-400 border-pink-400' : 'border-pink-300 hover:border-pink-400' }} flex items-center justify-center transition-all">
                                            @if($todo->is_completed)
                                                <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            @endif
                                        </button>
                                    </form>
                                    <div class="flex-1 min-w-0">
                                        <p class="task-title text-sm font-medium {{ $todo->is_completed ? 'line-through text-gray-400' : 'text-gray-700' }}">
                                            {{ $todo->title }}
                                        </p>
                                        @if($todo->description)
                                            <p class="text-xs text-gray-400 mt-0.5">{{ $todo->description }}</p>
                                        @endif
                                        <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                            <span class="badge {{ $todo->category_color }} text-xs">{{ $todo->category }}</span>
                                            @if($todo->due_time)
                                                <span class="text-xs text-gray-400">🕐 {{ $todo->due_time }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <form action="{{ route('todos.destroy', $todo) }}" method="POST" 
                                          onsubmit="return confirm('Delete this task?')" 
                                          class="flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-xl hover:bg-rose-100 text-rose-400 text-xs">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        @endif
    </div>
</div>
@endsection