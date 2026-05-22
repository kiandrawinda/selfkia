@extends('layouts.app')
@section('title', 'Year Wishlist')
@section('page-title', 'Year Wishlist ✨')

@section('content')
<div class="space-y-6 animate-fade-in" x-data="{ showForm: false, editId: null }">

    <!-- Header stats -->
    <div class="card bg-gradient-to-r from-pink-50 to-rose-50">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-2xl text-pink-800">{{ $year }} Vision Board</h2>
                <p class="text-pink-500 text-sm mt-1">{{ $achieved }} achieved · {{ $inProgress }} in progress · {{ $total - $achieved - $inProgress }} to start</p>
                @if($total > 0)
                    <div class="mt-2 progress-bar w-48">
                        <div class="progress-fill" style="width: {{ round($achieved/$total*100) }}%"></div>
                    </div>
                @endif
            </div>
            <div class="flex items-center gap-3">
                <select class="input-field py-2 text-sm w-auto" onchange="window.location.href='{{ route('wishlist.index') }}?year='+this.value+'&filter={{ $filter }}'">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                <button @click="showForm = true" class="btn-primary text-sm py-2 whitespace-nowrap">+ Add Wish</button>
            </div>
        </div>
    </div>

    <!-- Filter tabs -->
    <div class="flex gap-2 flex-wrap">
        @foreach(['all'=>'All ✨','not_started'=>'💭 To Start','in_progress'=>'🌱 In Progress','achieved'=>'🎉 Achieved'] as $key => $label)
            <a href="{{ route('wishlist.index', ['year' => $year, 'filter' => $key]) }}"
               class="{{ $filter === $key ? 'btn-primary text-sm py-1.5' : 'btn-secondary text-sm py-1.5' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Add form -->
    <div x-show="showForm" x-transition class="card border-pink-200">
        <h3 class="font-display text-lg text-pink-800 mb-4">Add to Vision Board ✨</h3>
        <form action="{{ route('wishlist.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="year" value="{{ $year }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="input-label">Dream / Goal *</label>
                    <input type="text" name="title" placeholder="What do you wish for?" class="input-field" required>
                </div>
                <div>
                    <label class="input-label">Category</label>
                    <select name="category" class="input-field">
                        <option value="dream">💭 Dream</option>
                        <option value="travel">✈️ Travel</option>
                        <option value="skill">📚 Skill</option>
                        <option value="purchase">🛍️ Purchase</option>
                        <option value="experience">🌟 Experience</option>
                    </select>
                </div>
                <div>
                    <label class="input-label">Target Date (optional)</label>
                    <input type="date" name="target_date" class="input-field">
                </div>
                <div class="sm:col-span-2">
                    <label class="input-label">Image URL (optional)</label>
                    <input type="url" name="image_url" placeholder="https://... (paste image link for vision board)" class="input-field">
                </div>
                <div class="sm:col-span-2">
                    <label class="input-label">Description</label>
                    <textarea name="description" rows="2" placeholder="Why do you want this?" class="input-field resize-none"></textarea>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Add to Board ✨</button>
                <button type="button" @click="showForm = false" class="btn-secondary">Cancel</button>
            </div>
        </form>
    </div>

    <!-- Wishlist grid -->
    @if($wishlists->isEmpty())
        <div class="card text-center py-16">
            <div class="text-6xl mb-4">✨</div>
            <h3 class="font-display text-2xl text-pink-600 mb-2">Your vision board is empty</h3>
            <p class="text-pink-400">Add your dreams, goals, and wishes for {{ $year }}!</p>
            <button @click="showForm = true" class="btn-primary mt-4">Start Your Vision Board</button>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($wishlists as $wish)
                <div class="card p-0 overflow-hidden group" x-data="{ editing: false }">
                    <!-- Image -->
                    @if($wish->image_url)
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ $wish->image_url }}" alt="{{ $wish->title }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                 onerror="this.parentElement.style.display='none'">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            <div class="absolute top-3 right-3">
                                <span class="badge {{ $wish->status_color }} text-xs backdrop-blur-sm">{{ $wish->status_label }}</span>
                            </div>
                        </div>
                    @else
                        <div class="h-28 bg-gradient-to-br from-pink-100 to-rose-100 flex items-center justify-center relative">
                            <span class="text-5xl">{{ $wish->category_icon }}</span>
                            <div class="absolute top-3 right-3">
                                <span class="badge {{ $wish->status_color }} text-xs">{{ $wish->status_label }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="p-5">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <h4 class="font-display text-base text-pink-800">{{ $wish->title }}</h4>
                            <span class="text-lg flex-shrink-0">{{ $wish->category_icon }}</span>
                        </div>
                        
                        @if($wish->description)
                            <p class="text-xs text-gray-500 mb-3 line-clamp-2">{{ $wish->description }}</p>
                        @endif

                        @if($wish->target_date)
                            <p class="text-xs text-pink-400 mb-3">🗓️ {{ $wish->target_date->format('d M Y') }}</p>
                        @endif

                        <!-- Progress -->
                        <div class="mb-3">
                            <div class="flex justify-between text-xs text-pink-400 mb-1">
                                <span>Progress</span>
                                <span>{{ $wish->progress }}%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $wish->progress }}%"></div>
                            </div>
                        </div>

                        <!-- Update progress form -->
                        <div x-show="!editing">
                            <button @click="editing = true" class="w-full btn-secondary text-xs py-2 mb-2">Update Progress</button>
                        </div>
                        
                        <div x-show="editing" x-transition>
                            <form action="{{ route('wishlist.update', $wish) }}" method="POST" class="space-y-2">
                                @csrf @method('PATCH')
                                <div>
                                    <label class="text-xs text-pink-500">Progress: <span x-text="progressVal+'%'">{{ $wish->progress }}%</span></label>
                                    <input type="range" name="progress" min="0" max="100" value="{{ $wish->progress }}"
                                           class="w-full accent-pink-400" x-model="progressVal" x-init="progressVal = {{ $wish->progress }}">
                                </div>
                                <select name="status" class="input-field py-1.5 text-xs">
                                    <option value="not_started" {{ $wish->status === 'not_started' ? 'selected' : '' }}>💭 Not Started</option>
                                    <option value="in_progress" {{ $wish->status === 'in_progress' ? 'selected' : '' }}>🌱 In Progress</option>
                                    <option value="achieved" {{ $wish->status === 'achieved' ? 'selected' : '' }}>✨ Achieved!</option>
                                </select>
                                <div class="flex gap-2">
                                    <button type="submit" class="flex-1 btn-primary text-xs py-1.5">Save</button>
                                    <button type="button" @click="editing = false" class="btn-secondary text-xs py-1.5">Cancel</button>
                                </div>
                            </form>
                        </div>

                        <!-- Delete -->
                        <form action="{{ route('wishlist.destroy', $wish) }}" method="POST" 
                              onsubmit="return confirm('Remove this wish?')" class="mt-2">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full text-xs text-rose-300 hover:text-rose-500 py-1 transition-colors">
                                Remove
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection