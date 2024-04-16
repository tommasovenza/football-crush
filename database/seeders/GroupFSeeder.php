<?php

namespace Database\Seeders;

use App\Models\GroupF;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GroupFSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $teams = ['turchia', 'georgia', 'portogallo', 'rep. ceca'];

        foreach ($teams as $team) {
            $new_group_f = new GroupF();
            $new_group_f->team_name = $team;
            $new_group_f->matches_played = 0;
            $new_group_f->wins = 0;
            $new_group_f->draws = 0;
            $new_group_f->losses = 0;
            $new_group_f->goals_scored = 0;
            $new_group_f->goals_conceded = 0;
            $new_group_f->goal_difference = 0;
            $new_group_f->points = 0;
            $new_group_f->save();
        }
    }
}
