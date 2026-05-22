<?php

namespace App\Policies;

use App\Models\MonthlyGoal;
use App\Models\User;

class MonthlyGoalPolicy
{
    public function update(User $user, MonthlyGoal $goal): bool { return $user->id === $goal->user_id; }
    public function delete(User $user, MonthlyGoal $goal): bool { return $user->id === $goal->user_id; }
}