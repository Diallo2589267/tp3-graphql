<?php

namespace App\Repository;

interface ReviewRepositoryInterface extends RepositoryInterface
{
    public function userOwnsRental(int $userId, int $rentalId): bool;

    public function existsForRental(int $rentalId): bool;
}