<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\Actor;
use Illuminate\Support\Facades\DB;

final class CreateActor
{
    public function __invoke($root, array $args)
    {
        return DB::transaction(function () use ($args) {

            // Création de l'acteur
            $actor = Actor::create([
                'last_name' => $args['last_name'],
                'first_name' => $args['first_name'],
                'birthdate' => $args['birthdate'],
            ]);

            // Association de l'acteur au film
            $actor->films()->sync($args['film_ids']);

            return $actor;
        });
    }
}