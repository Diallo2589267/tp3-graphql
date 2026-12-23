<?php

namespace App\GraphQL\Queries;

use App\Models\Critic;
use Illuminate\Support\Facades\DB;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use GraphQL\Type\Definition\ResolveInfo;

final class CreateCritic
{
    public function __invoke(
        $root,
        array $args,
        GraphQLContext $context,
        ResolveInfo $resolveInfo
    ): Critic {
        return DB::transaction(function () use ($args) {

            // Création de l'avis
            $critic = Critic::create([
                'user_id' => $args['user_id'],
                'film_id' => $args['film_id'],
                'score' => $args['score'],
                'comment' => $args['comment'],
            ]);

            // Calcul des statistiques du film
            $statistics = DB::table('critics')
                ->where('film_id', $critic->film_id)
                ->selectRaw('AVG(score) as score, COUNT(*) as votes')
                ->first();

            $data = [
                'score' => $statistics->score,
                'votes' => $statistics->votes,
                'updated_at' => now(),
            ];

            $existingStatistics = DB::table('film_rating_statistics')
                ->where('film_id', $critic->film_id)
                ->exists();

            if ($existingStatistics) {
                DB::table('film_rating_statistics')
                    ->where('film_id', $critic->film_id)
                    ->update($data);
            } else {
                DB::table('film_rating_statistics')->insert([
                    'film_id' => $critic->film_id,
                    ...$data,
                    'created_at' => now(),
                ]);
            }

            return $critic;
        });
    }
}