<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = ['user_id', 'title', 'description', 'category', 'priority', 'is_completed', 'due_date', 'due_time'];
    protected $casts = ['is_completed' => 'boolean', 'due_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }

    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'work' => 'bg-blue-100 text-blue-700',
            'health' => 'bg-green-100 text-green-700',
            'study' => 'bg-purple-100 text-purple-700',
            'personal' => 'bg-pink-100 text-pink-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            'high' => 'bg-rose-100 text-rose-700',
            'medium' => 'bg-amber-100 text-amber-700',
            'low' => 'bg-green-100 text-green-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function scopeForDate($query, $date) { return $query->whereDate('due_date', $date); }
    public function scopeToday($query) { return $query->whereDate('due_date', today()); }
    public function scopeCompleted($query) { return $query->where('is_completed', true); }
    public function scopePending($query) { return $query->where('is_completed', false); }
}