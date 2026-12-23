<?php

namespace App\Repository;

interface RentalRepositoryInterface extends RepositoryInterface
{
    public function getActiveRentalsByUser(int $userId);
}
