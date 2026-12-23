<?php

namespace App\Repository;

use App\Models\User;

interface UserRepositoryInterface extends RepositoryInterface
{
  public function updatePassword(User $user, string $password): bool;
  public function findByLogin(string $login): ?User;
}