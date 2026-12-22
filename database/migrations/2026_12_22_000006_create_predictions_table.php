<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Un pronostico per partita per schedina.
     * Nella fase finale salva anche le squadre messe dal giocatore in quella sfida.
     */
    public function up(): void
    {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('match_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('home_goals')->nullable();
            $table->unsignedTinyInteger('away_goals')->nullable();
            // Solo fase finale
            $table->foreignId('home_team_id')->nullable()->constrained('teams')->restrictOnDelete();
            $table->foreignId('away_team_id')->nullable()->constrained('teams')->restrictOnDelete();
            $table->foreignId('winner_team_id')->nullable()->constrained('teams')->restrictOnDelete();
            $table->string('decided_in', 12)->nullable();
            // Cache ricalcolata a ogni risultato inserito
            $table->unsignedSmallInteger('points')->default(0);
            $table->timestamps();

            $table->unique(['entry_id', 'match_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
