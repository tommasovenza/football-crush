<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Le squadre calcolate dai gironi quando l'admin ha confermato gli ottavi
     * (source => id squadra). Se il calcolo di oggi è diverso, un girone è cambiato.
     * Le squadre confermate, anche corrette a mano, stanno in matches.
     */
    public function up(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->json('confirmed_qualifiers')->nullable()->after('predictions_close_at');
        });
    }

    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn('confirmed_qualifiers');
        });
    }
};
