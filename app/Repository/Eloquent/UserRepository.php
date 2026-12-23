<?php

namespace App\Repository\Eloquent;

use App\Models\User;
use App\Repository\UserRepositoryInterface;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    public function updatePassword(User $user, string $password): bool
    {
        return $user->update([
            
            'password' => $password
        ]);
    }

    public function findByLogin(string $login): ?User
    {
        return $this->model
            ->where('login', $login)
            ->first();
    }
}
