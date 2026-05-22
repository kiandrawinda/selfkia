<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $fillable = ['user_id', 'year', 'title', 'description', 'category', 'image_url', 'status', 'progress', 'target_date'];
    protected $casts = ['target_date' => 'date', 'progress' => 'integer'];

    public function user() { return $this->belongsTo(User::class); }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'achieved' => 'bg-green-100 text-green-700',
            'in_progress' => 'bg-blue-100 text-blue-700',
            default => 'bg-gray-100 text-gray-600',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'achieved' => '✨ Achieved',
            'in_progress' => '🌱 In Progress',
            default => '💭 Not Started',
        };
    }

    public function getCategoryIconAttribute(): string
    {
        return match($this->category) {
            'travel' => '✈️',
            'skill' => '📚',
            'purchase' => '🛍️',
            'experience' => '🌟',
            default => '💭',
        };
    }
}