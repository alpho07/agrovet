<?php

namespace App\Support;

class FilamentPermission
{
    public static function can(string $permission): bool
    {
        $user = auth()->user();

        if (!$user) {
            return false;
        }

        return $user->can($permission);
    }
}
