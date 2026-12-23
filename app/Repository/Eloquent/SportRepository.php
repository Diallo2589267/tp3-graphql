<?php

namespace App\Repository\Eloquent;

use App\Models\Sport;
use App\Repository\SportRepositoryInterface;

// Référence : Theorie_-_Repository(1).pdf, page 8
// Adaptation avec l'assistance de ChatGPT.

class SportRepository extends BaseRepository implements SportRepositoryInterface
{
    public function __construct(Sport $sport)
    {
        parent::__construct($sport);
    }
}
