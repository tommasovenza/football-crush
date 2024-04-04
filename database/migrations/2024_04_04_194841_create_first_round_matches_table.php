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
        Schema::create('first_round_matches', function (Blueprint $table) {
            $table->id();
            $table->string('winning_team');
            $table->string('losing_team');
            $table->string('match_results');
            // create column
            $table->unsignedBigInteger('user_id');
            // set as foreign key
            $table->foreign('user_id')
                ->references('id')
                ->on('users');
            // create column
            $table->unsignedBigInteger('prediction_id');
            // set as foreign key
            $table->foreign('prediction_id')
                ->references('id')
                ->on('first_games');
            // create column
            $table->unsignedBigInteger('prediction_id_2');
            // set as foreign key
            $table->foreign('prediction_id_2')
                ->references('id')
                ->on('second_games');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('first_round_matches');
    }
};
