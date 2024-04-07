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
        Schema::create('group_a', function (Blueprint $table) {
            $table->id();
            $table->string('team_name')->nullable();
            $table->integer('matches_played')->nullable();
            $table->integer('wins')->nullable();
            $table->integer('draws')->nullable();
            $table->integer('losses')->nullable();
            $table->integer('goals_scored')->nullable();
            $table->integer('goals_conceded')->nullable();
            $table->integer('goal_difference')->nullable();
            $table->integer('points')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_a');
    }
};
