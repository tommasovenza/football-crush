<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tutte le partite del torneo, gironi e fase finale, create subito.
     * Le partite a eliminazione diretta nascono senza squadre: i source dicono
     * da dove arrivano ("1A" = prima del girone A, "W:R16-1" = vincente ottavo 1).
     */
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
            $table->string('stage', 10);                              // App\Enums\Stage
            $table->foreignId('group_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slot', 10);                               // A-1, R16-1, QF-2, F
            $table->string('home_source', 20)->nullable();
            $table->string('away_source', 20)->nullable();
            $table->foreignId('home_team_id')->nullable()->constrained('teams')->restrictOnDelete();
            $table->foreignId('away_team_id')->nullable()->constrained('teams')->restrictOnDelete();
            $table->dateTime('kickoff_at')->nullable();
            // Risultato reale al 120', rigori esclusi
            $table->unsignedTinyInteger('home_goals')->nullable();
            $table->unsignedTinyInteger('away_goals')->nullable();
            $table->string('decided_in', 12)->nullable();             // App\Enums\DecidedIn (solo fase finale)
            $table->foreignId('winner_team_id')->nullable()->constrained('teams')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['tournament_id', 'slot']);
            $table->index(['tournament_id', 'stage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
