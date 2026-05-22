<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyPlan extends Model
{
    protected $fillable = ['user_id', 'year', 'month', 'event_date', 'title', 'description', 'color', 'type'];
    protected $casts = ['event_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
}