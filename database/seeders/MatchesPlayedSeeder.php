<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PlayedMatch;

class MatchesPlayedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        for ($i = 0; $i < 13; $i++) {
            # code...
            $new_played_match = new PlayedMatch();
            $new_played_match->match = $i + 14 . ' June';
            $new_played_match->save();
        }
    }
}
