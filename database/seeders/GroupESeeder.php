<?php

namespace Database\Seeders;

use App\Models\GroupE;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GroupESeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $teams = ['belgio', 'slovacchia', 'romania', 'ucraina'];

        foreach ($teams as $team) {
            $new_group_e = new GroupE();
            $new_group_e->team_name = $team;
            $new_group_e->matches_played = 0;
            $new_group_e->wins = 0;
            $new_group_e->draws = 0;
            $new_group_e->losses = 0;
            $new_group_e->goals_scored = 0;
            $new_group_e->goals_conceded = 0;
            $new_group_e->goal_difference = 0;
            $new_group_e->points = 0;
            $new_group_e->save();
        }
    }
}
