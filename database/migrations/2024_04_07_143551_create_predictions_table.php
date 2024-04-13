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
        Schema::create('predictions', function (Blueprint $table) {
            $table->id('prediction_id');
            // create column
            $table->unsignedBigInteger('user_id');
            // set as foreign key
            $table->foreign('user_id')
                ->references('user_id')
                ->on('users');
            $table->string('prediction_name');
            $table->integer('total_score')->nullable();
            // matches table => for now only groups matches
            $table->integer('score_first_match')->nullable();
            $table->integer('score_second_match')->nullable();
            $table->integer('score_third_match')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
