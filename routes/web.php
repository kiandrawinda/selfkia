<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : view('welcome');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Todos
    Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');
    Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');
    Route::patch('/todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
    Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');

    // Planner
    Route::get('/planner', [PlannerController::class, 'index'])->name('planner.index');
    Route::post('/planner/plans', [PlannerController::class, 'storePlan'])->name('planner.plans.store');
    Route::delete('/planner/plans/{plan}', [PlannerController::class, 'destroyPlan'])->name('planner.plans.destroy');
    Route::post('/planner/goals', [PlannerController::class, 'storeGoal'])->name('planner.goals.store');
    Route::patch('/planner/goals/{goal}/toggle', [PlannerController::class, 'toggleGoal'])->name('planner.goals.toggle');
    Route::delete('/planner/goals/{goal}', [PlannerController::class, 'destroyGoal'])->name('planner.goals.destroy');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::patch('/wishlist/{wishlist}', [WishlistController::class, 'update'])->name('wishlist.update');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // Journal
    Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
    Route::post('/journal', [JournalController::class, 'store'])->name('journal.store');
    Route::post('/journal/habit-toggle', [JournalController::class, 'toggleHabit'])->name('journal.habit.toggle');
    Route::post('/journal/habits', [JournalController::class, 'storeHabit'])->name('journal.habits.store');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';