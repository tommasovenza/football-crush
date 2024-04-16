<?php

namespace Database\Seeders;

use App\Models\GroupA;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GroupASeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $teams = ['germania', 'scozia', 'ungheria', 'svizzera'];

        foreach ($teams as $team) {
            $new_group_a = new GroupA();
            $new_group_a->team_name = $team;
            $new_group_a->matches_played = 0;
            $new_group_a->wins = 0;
            $new_group_a->draws = 0;
            $new_group_a->losses = 0;
            $new_group_a->goals_scored = 0;
            $new_group_a->goals_conceded = 0;
            $new_group_a->goal_difference = 0;
            $new_group_a->points = 0;
            $new_group_a->save();
        }
    }
}
