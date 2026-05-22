<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $achievements = $user->achievements()->latest('earned_at')->get();
        $stats = [
            'journals' => $user->journals()->count(),
            'completed_todos' => $user->todos()->where('is_completed', true)->count(),
            'wishes_achieved' => $user->wishlists()->where('status', 'achieved')->count(),
            'habits' => $user->habits()->count(),
        ];
        return view('profile.edit', compact('user', 'achievements', 'stats'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'bio' => 'nullable|string|max:300',
            'avatar' => 'nullable|url|max:500',
        ]);

        $user->update($request->only(['name', 'email', 'bio', 'avatar']));
        return back()->with('success', 'Profile updated! 💕');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = auth()->user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password updated successfully!');
    }

    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', ['password' => ['required', 'current_password']]);
        $user = auth()->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}