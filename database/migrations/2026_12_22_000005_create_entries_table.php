<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Le schedine. Massimo 2 per utente e torneo (controllato nel model Entry).
     */
    public function up(): void
    {
        Schema::create('entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
            $table->string('name', 40);                               // nickname libero
            $table->string('type', 10);                               // App\Enums\EntryType: win | lose
            // Cache ricalcolata a ogni risultato inserito
            $table->unsignedInteger('points')->default(0);
            $table->unsignedSmallInteger('exact_count')->default(0);    // spareggio classifica principale
            $table->unsignedSmallInteger('outcomes_count')->default(0); // spareggio maglia nera
            $table->timestamps();

            $table->unique(['tournament_id', 'name']);
            $table->index(['tournament_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entries');
    }
};
