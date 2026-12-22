<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FilmRatingStatisticsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        // Lire le fichier JSON
        $json = file_get_contents(
            database_path('seeders/data_source.json')
        );

        if ($json === false) {
            throw new RuntimeException(
                'Impossible de lire le fichier data_source.json.'
            );
        }

        // Décoder le JSON en tableau PHP
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException(
                'Erreur JSON : ' . json_last_error_msg()
            );
        }

        // Vérifier la présence des données
        if (!isset($data['data']) || !is_array($data['data'])) {
            throw new RuntimeException(
                'Le fichier JSON doit contenir un tableau "data".'
            );
        }

        // Parcourir les films
        foreach ($data['data'] as $film) {

            $filmId = $film['id'] ?? null;
            $reviews = $film['reviews'] ?? [];

            if (!$filmId) {
                continue;
            }

            $totalScore = 0;
            $totalVotes = 0;

            // Calculer la moyenne pondérée
            foreach ($reviews as $review) {

                $score = (float) ($review['score'] ?? 0);
                $votes = (int) ($review['votes'] ?? 0);

                if ($votes <= 0) {
                    continue;
                }

                $totalScore += $score * $votes;
                $totalVotes += $votes;
            }

            // Calculer la moyenne
            $averageScore = $totalVotes > 0
                ? $totalScore / $totalVotes
                : 0;

            // Enregistrer les statistiques
            DB::table('film_rating_statistics')->updateOrInsert(
                ['film_id' => $filmId],
                [
                    'score' => round($averageScore, 2),
                    'votes' => $totalVotes,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $this->command->info(
            'Statistiques des films compilées avec succès.'
        );
    }
}
