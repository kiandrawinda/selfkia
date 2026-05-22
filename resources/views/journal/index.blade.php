@extends('layouts.app')
@section('title', 'Journal')
@section('page-title', 'Journal 📓')

@section('content')
<div class="space-y-6 animate-fade-in" x-data="{ showHabitForm: false }">

    <!-- Date navigation -->
    <div class="card">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('journal.index', ['date' => $selectedDate->copy()->subDay()->toDateString()]) }}"
                   class="p-2 rounded-xl hover:bg-pink-50 text-pink-500">←</a>
                <div class="text-center">
                    <h3 class="font-display text-xl text-pink-800">{{ $selectedDate->format('l') }}</h3>
                    <p class="text-pink-400 text-sm">{{ $selectedDate->format('d F Y') }}</p>
                </div>
                <a href="{{ route('journal.index', ['date' => $selectedDate->copy()->addDay()->toDateString()]) }}"
                   class="p-2 rounded-xl hover:bg-pink-50 text-pink-500">→</a>
            </div>
            <div class="sm:ml-auto flex gap-2">
                <input type="date" value="{{ $selectedDate->toDateString() }}"
                       class="input-field py-2 text-sm w-auto"
                       onchange="window.location.href='{{ route('journal.index') }}?date='+this.value">
                @if(!$selectedDate->isToday())
                    <a href="{{ route('journal.index') }}" class="btn-secondary text-sm py-2">Today</a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Journal form -->
        <div class="lg:col-span-2 space-y-5">
            <form action="{{ route('journal.store') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="journal_date" value="{{ $selectedDate->toDateString() }}">

                <!-- Mood tracker -->
                <div class="card">
                    <h3 class="font-display text-lg text-pink-800 mb-4">How are you feeling? 💕</h3>
                    <div class="flex items-center justify-center gap-3 flex-wrap">
                        @php
                            $moods = [
                                ['score' => 1, 'emoji' => '😔', 'label' => 'awful'],
                                ['score' => 2, 'emoji' => '😕', 'label' => 'bad'],
                                ['score' => 3, 'emoji' => '😊', 'label' => 'okay'],
                                ['score' => 4, 'emoji' => '😄', 'label' => 'good'],
                                ['score' => 5, 'emoji' => '🤩', 'label' => 'great'],
                            ];
                            $currentMood = $journal?->mood_score ?? 3;
                        @endphp
                        @foreach($moods as $mood)
                            <label class="flex flex-col items-center gap-1 cursor-pointer">
                                <input type="radio" name="mood_score" value="{{ $mood['score'] }}" 
                                       class="hidden" {{ $currentMood == $mood['score'] ? 'checked' : '' }}>
                                <input type="hidden" name="mood_label" value="{{ $mood['label'] }}">
                                <div class="mood-btn {{ $currentMood == $mood['score'] ? 'selected' : '' }}"
                                     onclick="selectMood({{ $mood['score'] }}, '{{ $mood['label'] }}')">
                                    <span class="text-3xl">{{ $mood['emoji'] }}</span>
                                </div>
                                <span class="text-xs text-pink-400 capitalize">{{ $mood['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Highlight -->
                <div class="card">
                    <label class="input-label font-display text-base">⭐ Highlight of the Day</label>
                    <input type="text" name="highlight_of_day" 
                           placeholder="What was the best thing that happened today?"
                           class="input-field"
                           value="{{ $journal?->highlight_of_day ?? old('highlight_of_day') }}">
                </div>

                <!-- Gratitude -->
                <div class="card">
                    <label class="input-label font-display text-base">🙏 Gratitude</label>
                    <p class="text-xs text-pink-400 mb-2">What are you grateful for today?</p>
                    <textarea name="gratitude" rows="3" 
                              placeholder="I am grateful for..."
                              class="input-field resize-none">{{ $journal?->gratitude ?? old('gratitude') }}</textarea>
                </div>

                <!-- Lesson learned -->
                <div class="card">
                    <label class="input-label font-display text-base">📚 Lesson Learned</label>
                    <p class="text-xs text-pink-400 mb-2">What did you learn or discover today?</p>
                    <textarea name="lesson_learned" rows="3"
                              placeholder="Today I learned..."
                              class="input-field resize-none">{{ $journal?->lesson_learned ?? old('lesson_learned') }}</textarea>
                </div>

                <!-- Affirmation -->
                <div class="card">
                    <label class="input-label font-display text-base">💪 Daily Affirmation</label>
                    <p class="text-xs text-pink-400 mb-2">Write a positive affirmation for yourself</p>
                    <input type="text" name="affirmation"
                           placeholder="I am... / I choose... / I deserve..."
                           class="input-field"
                           value="{{ $journal?->affirmation ?? old('affirmation') }}">
                </div>

                <!-- Free write -->
                <div class="card">
                    <label class="input-label font-display text-base">✏️ Free Write</label>
                    <p class="text-xs text-pink-400 mb-2">Write whatever's on your mind</p>
                    <textarea name="free_write" rows="5"
                              placeholder="Dear diary..."
                              class="input-field resize-none">{{ $journal?->free_write ?? old('free_write') }}</textarea>
                </div>

                <!-- Habit tracker -->
                @if($habits->isNotEmpty())
                <div class="card">
                    <div class="flex items-center justify-between mb-4">
                        <label class="font-display text-base text-pink-800">🌱 Habit Tracker</label>
                        <button type="button" @click="showHabitForm = !showHabitForm" class="btn-ghost text-sm">+ New Habit</button>
                    </div>
                    
                    <div x-show="showHabitForm" x-transition class="mb-4">
                        <div class="p-3 bg-pink-50 rounded-2xl space-y-2">
                            <input type="text" id="new-habit-name" placeholder="Habit name" class="input-field py-2 text-sm">
                            <div class="flex gap-2">
                                <input type="text" id="new-habit-icon" placeholder="Icon (emoji)" class="input-field py-2 text-sm w-24">
                                <button type="button" onclick="addHabit()" class="btn-primary text-sm py-2 flex-1">Add Habit</button>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @foreach($habits as $habit)
                            @php
                                $log = $habit->logs()->whereDate('log_date', $selectedDate)->first();
                                $completed = $log?->is_completed ?? false;
                            @endphp
                            <div class="flex items-center gap-3 p-3 rounded-2xl hover:bg-pink-50 transition-colors">
                                <span class="text-xl">{{ $habit->icon }}</span>
                                <span class="flex-1 text-sm text-gray-700">{{ $habit->name }}</span>
                                <label class="relative cursor-pointer">
                                    <input type="checkbox" name="habits[{{ $habit->id }}]" value="1" 
                                           {{ $completed ? 'checked' : '' }}
                                           class="sr-only peer">
                                    <div class="w-11 h-6 bg-pink-100 peer-checked:bg-pink-400 rounded-full transition-colors duration-300 peer-checked:after:translate-x-5 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:w-5 after:h-5 after:transition-transform duration-300"></div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <button type="submit" class="btn-primary w-full py-3 text-base">
                    Save Journal Entry 💕
                </button>
            </form>
        </div>

        <!-- Right: Past entries -->
        <div class="space-y-5">
            <!-- Mood history chart -->
            @if($moodHistory->isNotEmpty())
            <div class="card">
                <h3 class="font-display text-base text-pink-800 mb-3">Mood Trend 📈</h3>
                <div class="h-32">
                    <canvas id="mood-chart" 
                            data-moods="{{ json_encode($moodHistory->map(fn($j) => ['date' => $j->journal_date->format('d/m'), 'score' => $j->mood_score])) }}">
                    </canvas>
                </div>
            </div>
            @endif

            <!-- Recent entries -->
            <div class="card">
                <h3 class="font-display text-base text-pink-800 mb-3">Past Entries</h3>
                @if($recentJournals->isEmpty())
                    <p class="text-pink-400 text-sm text-center py-4">No entries yet</p>
                @else
                    <div class="space-y-2">
                        @foreach($recentJournals as $entry)
                            <a href="{{ route('journal.index', ['date' => $entry->journal_date->toDateString()]) }}"
                               class="flex items-center gap-3 p-2 rounded-xl hover:bg-pink-50 transition-colors group">
                                <div class="w-10 h-10 rounded-xl bg-pink-50 flex flex-col items-center justify-center flex-shrink-0">
                                    <span class="text-base">{{ $entry->mood_emoji }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-medium text-gray-700">{{ $entry->journal_date->format('d M Y') }}</p>
                                    @if($entry->highlight_of_day)
                                        <p class="text-xs text-gray-400 truncate">{{ $entry->highlight_of_day }}</p>
                                    @endif
                                </div>
                                <span class="text-xs text-pink-300 group-hover:text-pink-500">→</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Quick affirmation -->
            <div class="card bg-gradient-to-br from-pink-50 to-rose-50 text-center">
                <p class="font-accent text-2xl text-pink-500 mb-1">Today's reminder</p>
                <p class="text-pink-700 text-sm italic">"You are doing better than you think 🌸"</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectMood(score, label) {
    document.querySelectorAll('.mood-btn').forEach(btn => btn.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    
    // Update all radio buttons
    document.querySelectorAll('input[name="mood_score"]').forEach(r => r.checked = false);
    const radios = document.querySelectorAll('input[name="mood_score"]');
    radios.forEach(r => { if(r.value == score) r.checked = true; });
    
    // Update mood_label
    document.querySelector('input[name="mood_label"]').value = label;
}

async function addHabit() {
    const name = document.getElementById('new-habit-name').value;
    const icon = document.getElementById('new-habit-icon').value;
    if (!name) return;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('journal.habits.store') }}';
    form.innerHTML = `
        <input name="_token" value="{{ csrf_token() }}">
        <input name="name" value="${name}">
        <input name="icon" value="${icon || '⭐'}">
    `;
    document.body.appendChild(form);
    form.submit();
}
</script>
@endpush