<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                   // Mondiali femminili
            $table->string('edition');                                // Brasil 2027
            $table->string('slug')->unique();                         // mondiali-femminili-2027
            $table->unsignedTinyInteger('qualifiers_per_group')->default(2);
            $table->unsignedTinyInteger('best_thirds')->default(0);
            // Criteri di spareggio nei gironi, in ordine (vedi App\Enums\Tiebreaker).
            // Dopo l'ultimo criterio: ranking FIFA, poi ordine alfabetico.
            $table->json('tiebreakers');
            $table->dateTime('predictions_close_at')->nullable();     // fischio d'inizio della prima partita
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
