@extends('layouts.app')
@section('title', 'Profile')
@section('page-title', 'My Profile 👤')

@section('content')
<div class="space-y-6 animate-fade-in max-w-3xl">

    <!-- Profile card -->
    <div class="card bg-gradient-to-br from-pink-50 to-rose-50">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-pink-400 to-rose-400 flex items-center justify-center text-white text-3xl font-bold overflow-hidden flex-shrink-0 shadow-pink">
                @if($user->avatar)
                    <img src="{{ $user->avatar }}" class="w-full h-full object-cover" alt="Avatar">
                @else
                    {{ substr($user->name, 0, 1) }}
                @endif
            </div>
            <div>
                <h2 class="font-display text-2xl text-pink-800">{{ $user->name }}</h2>
                <p class="text-pink-500 text-sm">{{ $user->email }}</p>
                @if($user->bio)
                    <p class="text-gray-600 text-sm mt-1 italic">{{ $user->bio }}</p>
                @endif
                <div class="flex items-center gap-2 mt-2">
                    <span class="streak-flame text-xl">🔥</span>
                    <span class="text-pink-600 font-semibold">{{ $user->streak_count }} day streak</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        @foreach([
            ['📓', $stats['journals'], 'Journal Entries'],
            ['✅', $stats['completed_todos'], 'Tasks Done'],
            ['✨', $stats['wishes_achieved'], 'Dreams Achieved'],
            ['🌱', $stats['habits'], 'Active Habits'],
        ] as [$icon, $count, $label])
            <div class="card-sm text-center">
                <div class="text-2xl mb-1">{{ $icon }}</div>
                <div class="text-xl font-bold text-pink-600">{{ $count }}</div>
                <div class="text-xs text-pink-400">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <!-- Edit profile form -->
    <div class="card">
        <h3 class="font-display text-lg text-pink-800 mb-4">Edit Profile</h3>
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf @method('PATCH')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="input-label">Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input-field" required>
                </div>
                <div>
                    <label class="input-label">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input-field" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="input-label">Avatar URL</label>
                    <input type="url" name="avatar" value="{{ old('avatar', $user->avatar) }}" 
                           placeholder="https://..." class="input-field">
                </div>
                <div class="sm:col-span-2">
                    <label class="input-label">Bio</label>
                    <textarea name="bio" rows="2" placeholder="Tell us a little about yourself..." class="input-field resize-none">{{ old('bio', $user->bio) }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn-primary">Save Changes 💕</button>
        </form>
    </div>

    <!-- Change password -->
    <div class="card">
        <h3 class="font-display text-lg text-pink-800 mb-4">Change Password</h3>
        <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="input-label">Current Password</label>
                <input type="password" name="current_password" class="input-field" required>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="input-label">New Password</label>
                    <input type="password" name="password" class="input-field" required>
                </div>
                <div>
                    <label class="input-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="input-field" required>
                </div>
            </div>
            <button type="submit" class="btn-primary">Update Password</button>
        </form>
    </div>

    <!-- Achievements -->
    @if($achievements->isNotEmpty())
    <div class="card">
        <h3 class="font-display text-lg text-pink-800 mb-4">My Badges 🏆</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
            @foreach($achievements as $achievement)
                <div class="text-center p-4 bg-gradient-to-br from-pink-50 to-rose-50 rounded-2xl border border-pink-100">
                    <div class="text-3xl mb-1">{{ $achievement->badge_icon }}</div>
                    <p class="text-xs font-semibold text-pink-800">{{ $achievement->badge_name }}</p>
                    <p class="text-xs text-pink-400 mt-0.5">{{ $achievement->badge_description }}</p>
                    <p class="text-xs text-gray-300 mt-1">{{ $achievement->earned_at->format('d M') }}</p>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Danger zone -->
    <div class="card border-rose-200 bg-rose-50/50">
        <h3 class="font-display text-lg text-rose-700 mb-2">Danger Zone</h3>
        <p class="text-sm text-rose-500 mb-4">Once you delete your account, all data will be permanently removed.</p>
        <form action="{{ route('profile.destroy') }}" method="POST"
              onsubmit="return confirm('Are you sure? This cannot be undone.')">
            @csrf @method('DELETE')
            <input type="password" name="password" placeholder="Confirm your password" class="input-field mb-3" required>
            <button type="submit" class="bg-rose-400 hover:bg-rose-500 text-white px-6 py-2 rounded-2xl text-sm font-medium transition-colors">
                Delete Account
            </button>
        </form>
    </div>
</div>
@endsection