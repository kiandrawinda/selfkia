@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6 animate-fade-in">
    
    <!-- Greeting + Quote -->
    <div class="card bg-gradient-to-r from-pink-50 via-rose-50 to-pink-50 border-pink-200">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-2xl text-pink-800">
                    {{ now()->hour < 12 ? '🌅 Good morning' : (now()->hour < 17 ? '☀️ Good afternoon' : '🌙 Good evening') }},
                    <span class="text-rose-600">{{ $user->first_name }}</span>!
                </h2>
                <p class="text-pink-500 mt-1 text-sm">{{ now()->format('l, F j, Y') }}</p>
                <blockquote class="mt-3 italic text-pink-700 text-sm border-l-2 border-pink-300 pl-3">
                    "{{ $quote['quote'] }}" — {{ $quote['author'] }}
                </blockquote>
            </div>
            <div class="flex-shrink-0">
                <div class="relative w-24 h-24">
                    <svg class="w-24 h-24 -rotate-90" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="42" fill="none" stroke="#fce7f3" stroke-width="8"/>
                        <circle cx="50" cy="50" r="42" fill="none" stroke="#f472b6" stroke-width="8"
                                stroke-dasharray="{{ 2 * pi() * 42 }}"
                                stroke-dashoffset="{{ 2 * pi() * 42 * (1 - $progressPercent / 100) }}"
                                stroke-linecap="round" class="transition-all duration-1000 progress-ring__circle"
                                data-progress="{{ $progressPercent }}"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-xl font-bold text-pink-600">{{ $progressPercent }}%</span>
                        <span class="text-xs text-pink-400">done</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card-sm text-center">
            <div class="text-2xl mb-1">🔥</div>
            <div class="text-2xl font-bold text-pink-600">{{ $user->streak_count }}</div>
            <div class="text-xs text-pink-400">Day Streak</div>
        </div>
        <div class="card-sm text-center">
            <div class="text-2xl mb-1">✅</div>
            <div class="text-2xl font-bold text-pink-600">{{ $completedToday }}/{{ $totalToday }}</div>
            <div class="text-xs text-pink-400">Tasks Today</div>
        </div>
        <div class="card-sm text-center">
            <div class="text-2xl mb-1">✨</div>
            <div class="text-2xl font-bold text-pink-600">{{ auth()->user()->wishlists()->where('status', 'achieved')->count() }}</div>
            <div class="text-xs text-pink-400">Dreams Achieved</div>
        </div>
        <div class="card-sm text-center">
            <div class="text-2xl mb-1">📓</div>
            <div class="text-2xl font-bold text-pink-600">{{ auth()->user()->journals()->count() }}</div>
            <div class="text-xs text-pink-400">Journal Entries</div>
        </div>
    </div>

    <!-- Main grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Today's tasks + Upcoming -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Today's tasks -->
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display text-lg text-pink-800">Today's Tasks</h3>
                    <a href="{{ route('todos.index') }}" class="btn-ghost text-sm">View all →</a>
                </div>
                @if($todayTodos->isEmpty())
                    <div class="text-center py-8">
                        <div class="text-4xl mb-2">🌸</div>
                        <p class="text-pink-400 text-sm">No tasks today. Enjoy your day!</p>
                        <a href="{{ route('todos.index') }}" class="btn-secondary text-sm mt-3 inline-block">Add a task</a>
                    </div>
                @else
                    <div class="progress-bar mb-4">
                        <div class="progress-fill" style="width: {{ $progressPercent }}%"></div>
                    </div>
                    <div class="space-y-2">
                        @foreach($todayTodos->take(5) as $todo)
                            <div class="task-item flex items-center gap-3 p-3 rounded-2xl hover:bg-pink-50 transition-colors">
                                <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="flex-shrink-0">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-5 h-5 rounded-lg border-2 {{ $todo->is_completed ? 'bg-pink-400 border-pink-400' : 'border-pink-300' }} flex items-center justify-center transition-all">
                                        @if($todo->is_completed)<svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>@endif
                                    </button>
                                </form>
                                <span class="task-title flex-1 text-sm {{ $todo->is_completed ? 'line-through text-gray-400' : 'text-gray-700' }}">{{ $todo->title }}</span>
                                <span class="badge {{ $todo->category_color }} text-xs">{{ $todo->category }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Upcoming tasks -->
            @if($upcomingTodos->isNotEmpty())
            <div class="card">
                <h3 class="font-display text-lg text-pink-800 mb-4">Coming Up</h3>
                <div class="space-y-2">
                    @foreach($upcomingTodos as $todo)
                        <div class="flex items-center gap-3 p-2">
                            <div class="w-10 h-10 rounded-xl bg-pink-50 flex flex-col items-center justify-center flex-shrink-0">
                                <span class="text-xs font-bold text-pink-600">{{ $todo->due_date->format('d') }}</span>
                                <span class="text-xs text-pink-400">{{ $todo->due_date->format('M') }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-gray-700 truncate">{{ $todo->title }}</p>
                                <p class="text-xs text-pink-400">{{ $todo->due_date->diffForHumans() }}</p>
                            </div>
                            <span class="badge {{ $todo->priority_color }} text-xs">{{ $todo->priority }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Mood chart -->
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display text-lg text-pink-800">Mood This Week</h3>
                    <a href="{{ route('journal.index') }}" class="btn-ghost text-sm">Journal →</a>
                </div>
                <div class="h-40">
                    <canvas id="mood-chart" 
                            data-moods="{{ json_encode($moodData) }}"></canvas>
                </div>
                @if(!$todayJournal)
                    <div class="mt-3 p-3 bg-pink-50 rounded-2xl text-center">
                        <p class="text-pink-600 text-sm">How are you feeling today?</p>
                        <a href="{{ route('journal.index') }}" class="text-pink-500 text-sm font-medium hover:underline">Write in journal →</a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right sidebar -->
        <div class="space-y-6">
            
            <!-- Today's mood -->
            @if($todayJournal)
            <div class="card text-center">
                <p class="text-xs text-pink-400 uppercase tracking-wider mb-2">Today's Mood</p>
                <div class="text-5xl mb-2">{{ $todayJournal->mood_emoji }}</div>
                <p class="text-pink-600 font-medium capitalize">{{ $todayJournal->mood_label ?? 'Day ' . $todayJournal->mood_score }}/5</p>
                @if($todayJournal->highlight_of_day)
                    <p class="text-xs text-gray-500 mt-2 italic">"{{ $todayJournal->highlight_of_day }}"</p>
                @endif
            </div>
            @endif

            <!-- Habits -->
            @if($habits->isNotEmpty())
            <div class="card">
                <h3 class="font-display text-lg text-pink-800 mb-4">Today's Habits</h3>
                <div class="space-y-3">
                    @foreach($habits->take(5) as $habit)
                        <div class="flex items-center gap-3">
                            <span class="text-xl">{{ $habit->icon }}</span>
                            <span class="flex-1 text-sm text-gray-700">{{ $habit->name }}</span>
                            <div class="w-6 h-6 rounded-lg {{ $habit->isCompletedToday() ? 'bg-pink-400' : 'border-2 border-pink-200' }} flex items-center justify-center">
                                @if($habit->isCompletedToday())
                                    <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Wishlist preview -->
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display text-lg text-pink-800">Dream Board</h3>
                    <a href="{{ route('wishlist.index') }}" class="btn-ghost text-sm">All →</a>
                </div>
                @if($wishlists->isEmpty())
                    <p class="text-pink-400 text-sm text-center py-4">Add your first dream! ✨</p>
                @else
                    <div class="space-y-2">
                        @foreach($wishlists as $wish)
                            <div class="flex items-center gap-2 p-2 rounded-xl hover:bg-pink-50">
                                <span class="text-lg">{{ $wish->category_icon }}</span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-700 truncate">{{ $wish->title }}</p>
                                    <div class="progress-bar mt-1" style="height: 4px;">
                                        <div class="progress-fill" style="width: {{ $wish->progress }}%; height: 4px;"></div>
                                    </div>
                                </div>
                                <span class="text-xs {{ $wish->status === 'achieved' ? 'text-green-500' : 'text-pink-400' }}">
                                    {{ $wish->progress }}%
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Achievements -->
            @if($latestAchievements->isNotEmpty())
            <div class="card">
                <h3 class="font-display text-lg text-pink-800 mb-4">Recent Badges 🏆</h3>
                <div class="space-y-2">
                    @foreach($latestAchievements as $achievement)
                        <div class="flex items-center gap-3 p-2 bg-gradient-to-r from-pink-50 to-rose-50 rounded-2xl">
                            <span class="text-2xl">{{ $achievement->badge_icon }}</span>
                            <div>
                                <p class="text-sm font-medium text-pink-800">{{ $achievement->badge_name }}</p>
                                <p class="text-xs text-pink-400">{{ $achievement->badge_description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection