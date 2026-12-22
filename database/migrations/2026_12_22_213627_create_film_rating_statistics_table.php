<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('film_rating_statistics', function (Blueprint $table) {
             $table->id();

        $table->foreignId('film_id')
            ->unique()
            ->constrained('films')
            ->cascadeOnDelete();

        $table->decimal('score', 5, 2)->default(0);
        $table->unsignedInteger('votes')->default(0);

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('film_rating_statistics');
    }
};
