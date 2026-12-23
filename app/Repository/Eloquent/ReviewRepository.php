<?php

namespace App\Repository\Eloquent;

use App\Models\Rental;
use App\Models\Review;
use App\Repository\ReviewRepositoryInterface;

class ReviewRepository extends BaseRepository implements ReviewRepositoryInterface
{
    public function __construct(Review $review)
    {
        parent::__construct($review);
    }

    // Vérifier que la location appartient à l'utilisateur
    public function userOwnsRental(int $userId, int $rentalId): bool
    {
        return Rental::where('id', $rentalId)
            ->where('user_id', $userId)
            ->exists();
    }

    // Vérifier si un avis existe déjà pour cette location
    public function existsForRental(int $rentalId): bool
    {
        return Review::where('rental_id', $rentalId)->exists();
    }
}
