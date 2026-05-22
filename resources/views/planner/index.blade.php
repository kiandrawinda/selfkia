@extends('layouts.app')
@section('title', 'Monthly Planner')
@section('page-title', 'Monthly Planner')

@section('content')
<div class="space-y-6 animate-fade-in" x-data="{ showEventForm: false, showGoalForm: false, selectedDay: '' }">

    <!-- Month navigation -->
    <div class="card">
        <div class="flex items-center justify-between">
            @php
                $prev = $currentMonth->copy()->subMonth();
                $next = $currentMonth->copy()->addMonth();
            @endphp
            <a href="{{ route('planner.index', ['year' => $prev->year, 'month' => $prev->month]) }}"
               class="p-2 rounded-xl hover:bg-pink-50 text-pink-500 text-xl">←</a>
            <div class="text-center">
                <h2 class="font-display text-2xl text-pink-800">{{ $currentMonth->format('F Y') }}</h2>
                <p class="text-pink-400 text-sm">{{ $goalsAchieved }}/{{ $goalsTotal }} goals achieved</p>
            </div>
            <a href="{{ route('planner.index', ['year' => $next->year, 'month' => $next->month]) }}"
               class="p-2 rounded-xl hover:bg-pink-50 text-pink-500 text-xl">→</a>
        </div>
        @if($goalsTotal > 0)
            <div class="mt-3 progress-bar">
                <div class="progress-fill" style="width: {{ $goalsProgress }}%"></div>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Calendar -->
        <div class="lg:col-span-2 card">
            <div class="grid grid-cols-7 gap-1 mb-2">
                @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day)
                    <div class="text-center text-xs text-pink-400 font-semibold py-2">{{ $day }}</div>
                @endforeach
            </div>
            
            @php
                $startOfMonth = $currentMonth->copy()->startOfMonth();
                $endOfMonth = $currentMonth->copy()->endOfMonth();
                $startDay = $startOfMonth->dayOfWeek; // 0=Sunday
            @endphp
            
            <div class="grid grid-cols-7 gap-1">
                <!-- Empty cells -->
                @for($i = 0; $i < $startDay; $i++)
                    <div></div>
                @endfor
                
                @for($day = 1; $day <= $endOfMonth->day; $day++)
                    @php
                        $date = $currentMonth->copy()->setDay($day);
                        $dateStr = $date->toDateString();
                        $dayPlans = $plans->get($dateStr, collect());
                        $isToday = $date->isToday();
                    @endphp
                    <div class="relative group cursor-pointer p-1.5 rounded-2xl min-h-[60px] transition-all hover:bg-pink-50
                                {{ $isToday ? 'bg-gradient-to-br from-pink-100 to-rose-100 border border-pink-200' : '' }}"
                         @click="showEventForm = true; selectedDay = '{{ $dateStr }}'">
                        <div class="text-center">
                            <span class="text-xs font-medium {{ $isToday ? 'text-pink-700 font-bold' : 'text-gray-600' }} leading-none">{{ $day }}</span>
                        </div>
                        @if($dayPlans->isNotEmpty())
                            <div class="mt-1 space-y-0.5">
                                @foreach($dayPlans->take(2) as $plan)
                                    <div class="text-xs truncate px-1 py-0.5 rounded-lg text-white text-center"
                                         style="background-color: {{ $plan->color }}; font-size: 10px;">
                                        {{ Str::limit($plan->title, 8) }}
                                    </div>
                                @endforeach
                                @if($dayPlans->count() > 2)
                                    <div class="text-center text-xs text-pink-400">+{{ $dayPlans->count() - 2 }}</div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endfor
            </div>

            <!-- Add event form -->
            <div x-show="showEventForm" x-transition class="mt-4 pt-4 border-t border-pink-100">
                <h4 class="font-display text-base text-pink-800 mb-3">Add Event 📅</h4>
                <form action="{{ route('planner.plans.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="input-label text-xs">Title *</label>
                            <input type="text" name="title" class="input-field py-2 text-sm" placeholder="Event name" required>
                        </div>
                        <div>
                            <label class="input-label text-xs">Date *</label>
                            <input type="date" name="event_date" :value="selectedDay || '{{ $currentMonth->toDateString() }}'" class="input-field py-2 text-sm" required x-bind:value="selectedDay">
                        </div>
                        <div>
                            <label class="input-label text-xs">Type</label>
                            <select name="type" class="input-field py-2 text-sm">
                                <option value="event">Event</option>
                                <option value="reminder">Reminder</option>
                                <option value="appointment">Appointment</option>
                            </select>
                        </div>
                        <div>
                            <label class="input-label text-xs">Color</label>
                            <input type="color" name="color" value="#f472b6" class="input-field py-1.5 h-10 cursor-pointer">
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary text-sm py-2">Add Event</button>
                        <button type="button" @click="showEventForm = false" class="btn-secondary text-sm py-2">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Goals + Events list -->
        <div class="space-y-6">
            <!-- Monthly goals -->
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display text-lg text-pink-800">Monthly Goals 🎯</h3>
                    <button @click="showGoalForm = !showGoalForm" class="btn-ghost text-sm">+ Add</button>
                </div>
                
                <div x-show="showGoalForm" x-transition class="mb-4">
                    <form action="{{ route('planner.goals.store') }}" method="POST" class="space-y-2">
                        @csrf
                        <input type="hidden" name="year" value="{{ $year }}">
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="text" name="goal" placeholder="Your goal for this month..." class="input-field py-2 text-sm" required>
                        <button type="submit" class="btn-primary text-sm py-2 w-full">Add Goal</button>
                    </form>
                </div>

                @if($goals->isEmpty())
                    <p class="text-pink-400 text-sm text-center py-4">No goals yet. Set your intentions! 🌸</p>
                @else
                    <div class="space-y-2">
                        @foreach($goals as $goal)
                            <div class="flex items-start gap-2 group">
                                <form action="{{ route('planner.goals.toggle', $goal) }}" method="POST" class="flex-shrink-0 mt-0.5">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-5 h-5 rounded-lg border-2 {{ $goal->is_achieved ? 'bg-pink-400 border-pink-400' : 'border-pink-300' }} flex items-center justify-center">
                                        @if($goal->is_achieved)
                                            <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @endif
                                    </button>
                                </form>
                                <span class="flex-1 text-sm {{ $goal->is_achieved ? 'line-through text-gray-400' : 'text-gray-700' }}">{{ $goal->goal }}</span>
                                <form action="{{ route('planner.goals.destroy', $goal) }}" method="POST"
                                      class="opacity-0 group-hover:opacity-100">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-300 hover:text-rose-500 text-xs p-1">×</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Events list -->
            <div class="card">
                <h3 class="font-display text-lg text-pink-800 mb-4">Events This Month</h3>
                @php $allEvents = $plans->flatten()->sortBy('event_date'); @endphp
                @if($allEvents->isEmpty())
                    <p class="text-pink-400 text-sm text-center py-4">No events yet. Click a date to add! 📅</p>
                @else
                    <div class="space-y-2">
                        @foreach($allEvents as $plan)
                            <div class="flex items-start gap-3 p-2 rounded-xl group hover:bg-pink-50">
                                <div class="w-1 h-full rounded-full flex-shrink-0 self-stretch" style="background-color: {{ $plan->color }}; min-height: 36px;"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-700">{{ $plan->title }}</p>
                                    <p class="text-xs text-pink-400">{{ $plan->event_date->format('d M') }} · {{ $plan->type }}</p>
                                </div>
                                <form action="{{ route('planner.plans.destroy', $plan) }}" method="POST"
                                      class="opacity-0 group-hover:opacity-100">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-300 hover:text-rose-500 text-xs p-1">×</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection