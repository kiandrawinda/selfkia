<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    protected $fillable = ['user_id', 'journal_date', 'mood_score', 'mood_label', 'gratitude', 'lesson_learned', 'affirmation', 'free_write', 'highlight_of_day'];
    protected $casts = ['journal_date' => 'date', 'mood_score' => 'integer'];

    public function user() { return $this->belongsTo(User::class); }

    public function getMoodEmojiAttribute(): string
    {
        return match($this->mood_score) {
            1 => '😔',
            2 => '😕',
            3 => '😊',
            4 => '😄',
            5 => '🤩',
            default => '😊',
        };
    }

    public function getMoodColorAttribute(): string
    {
        return match($this->mood_score) {
            1 => 'text-blue-400',
            2 => 'text-purple-400',
            3 => 'text-yellow-400',
            4 => 'text-orange-400',
            5 => 'text-pink-500',
            default => 'text-gray-400',
        };
    }
}