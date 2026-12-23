<?php

namespace App\Policies;

use App\Models\Film;
use App\Models\User;

class FilmPolicy
{
     public function updateImage(User $user): bool
    {
        return $user->role()
            ->where('name', 'admin')
            ->exists();
    }
}