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
        Schema::create('second_round_matches', function (Blueprint $table) {
            $table->id('second_round_first_game_id');
            $table->string('winning_team');
            $table->string('losing_team');
            $table->string('match_results');
            // create column
            $table->unsignedBigInteger('user_id');
            // set as foreign key
            $table->foreign('user_id')
                ->references('user_id')
                ->on('users');
            $table->integer('user_score_first_match')->nullable();
            // create column
            $table->unsignedBigInteger('prediction_id');
            // set as foreign key
            $table->foreign('prediction_id')
                ->references('prediction_id')
                ->on('predictions');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_round_matches');
    }
};
