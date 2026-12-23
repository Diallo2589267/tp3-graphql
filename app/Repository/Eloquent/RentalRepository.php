<?php

namespace App\Repository\Eloquent;

use App\Models\Rental;
use App\Repository\RentalRepositoryInterface;

class RentalRepository extends BaseRepository implements RentalRepositoryInterface
{
    public function __construct(Rental $rental)
    {
        parent::__construct($rental);
    }

    public function getActiveRentalsByUser(int $userId)
    {
        return $this->model
            ->where('user_id', $userId)
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->get();
    }
}