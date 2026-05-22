<?php

namespace App\Policies;

use App\Models\MonthlyPlan;
use App\Models\MonthlyGoal;
use App\Models\User;

class MonthlyPlanPolicy
{
    public function update(User $user, MonthlyPlan $plan): bool { return $user->id === $plan->user_id; }
    public function delete(User $user, MonthlyPlan $plan): bool { return $user->id === $plan->user_id; }
}