<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Achievement;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $year = $request->get('year', now()->year);
        $filter = $request->get('filter', 'all');

        $query = $user->wishlists()->where('year', $year);
        if ($filter !== 'all') $query->where('status', $filter);

        $wishlists = $query->orderByRaw("FIELD(status, 'in_progress', 'not_started', 'achieved')")->get();
        $total = $user->wishlists()->where('year', $year)->count();
        $achieved = $user->wishlists()->where('year', $year)->where('status', 'achieved')->count();
        $inProgress = $user->wishlists()->where('year', $year)->where('status', 'in_progress')->count();

        $years = range(now()->year - 2, now()->year + 2);

        return view('wishlist.index', compact('wishlists', 'year', 'total', 'achieved', 'inProgress', 'filter', 'years'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:dream,travel,skill,purchase,experience',
            'description' => 'nullable|string|max:1000',
            'image_url' => 'nullable|url|max:500',
            'target_date' => 'nullable|date',
            'year' => 'required|integer',
        ]);

        auth()->user()->wishlists()->create($request->only(['title', 'category', 'description', 'image_url', 'target_date', 'year']));
        return redirect()->route('wishlist.index', ['year' => $request->year])->with('success', 'Wish added to your board! ✨');
    }

    public function update(Request $request, Wishlist $wishlist)
    {
        $this->authorize('update', $wishlist);
        $request->validate([
            'status' => 'required|in:not_started,in_progress,achieved',
            'progress' => 'required|integer|min:0|max:100',
        ]);

        $wishlist->update($request->only(['status', 'progress']));

        if ($request->status === 'achieved') {
            Achievement::checkAndAward(auth()->user());
        }

        return back()->with('success', $request->status === 'achieved' ? '🎉 Congratulations! Dream achieved!' : 'Progress updated!');
    }

    public function destroy(Wishlist $wishlist)
    {
        $this->authorize('delete', $wishlist);
        $year = $wishlist->year;
        $wishlist->delete();
        return redirect()->route('wishlist.index', ['year' => $year])->with('success', 'Wish removed');
    }
}