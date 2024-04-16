<?php

namespace Database\Seeders;

use App\Models\GroupC;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GroupCSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $teams = ['slovenia', 'danimarca', 'serbia', 'inghilterra'];

        foreach ($teams as $team) {
            $new_group_c = new GroupC();
            $new_group_c->team_name = $team;
            $new_group_c->matches_played = 0;
            $new_group_c->wins = 0;
            $new_group_c->draws = 0;
            $new_group_c->losses = 0;
            $new_group_c->goals_scored = 0;
            $new_group_c->goals_conceded = 0;
            $new_group_c->goal_difference = 0;
            $new_group_c->points = 0;
            $new_group_c->save();
        }
    }
}
