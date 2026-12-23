<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\Film;

final readonly class UpdateFilmImage
{
    public function __invoke($root, array $args)
    {
        $film = Film::findOrFail($args['id']);

        $film->update([
            'image' => $args['image'],
        ]);

        return $film;
    }
}
