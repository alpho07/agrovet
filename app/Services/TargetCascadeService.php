<?php

namespace App\Services;

use App\Models\SalesTarget;
use App\Models\User;

class TargetCascadeService
{
    /**
     * Cascades a supervisor's target to all subordinates
     */
    public function cascade(User $supervisor, string $month, float $targetAmount): void
    {
        $subordinates = $supervisor->subordinates;

        if ($subordinates->count() === 0) {
            return;
        }

        $perUser = $targetAmount / $subordinates->count();

        foreach ($subordinates as $user) {
            SalesTarget::create([
                'user_id' => $user->id,
                'target_month' => $month,
                'target_amount' => $perUser,
                'achieved_amount' => 0,
                'notes' => 'Cascaded from supervisor: ' . $supervisor->name,
            ]);

            // Recurse
            $this->cascade($user, $month, $perUser);
        }
    }
}
