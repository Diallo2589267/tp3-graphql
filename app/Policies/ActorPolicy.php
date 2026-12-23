<?php

namespace App\Policies;

use App\Models\Actor;
use App\Models\User;

class ActorPolicy
{
    public function create(User $user): bool
    {
        return $user->role()
            ->where('name', 'admin')
            ->exists();
    }
}