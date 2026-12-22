<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Archivio delle nazionali, riusato da tutti i tornei.
     */
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                  // nome in italiano
            $table->string('flag_code', 10)->unique();               // codice flag-icons: it, br, gb-eng
            $table->char('fifa_code', 3)->nullable()->unique();      // ITA, BRA, ENG
            $table->unsignedSmallInteger('fifa_ranking')->nullable(); // riserva finale negli spareggi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
