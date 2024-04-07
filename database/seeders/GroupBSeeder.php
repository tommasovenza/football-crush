<?php

namespace Database\Seeders;

use App\Models\GroupB;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GroupBSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $teams = ['spagna', 'croazia', 'italia', 'albania'];

        foreach ($teams as $team) {
            $new_group_b = new GroupB();
            $new_group_b->team_name = $team;
            $new_group_b->save();
        }
    }
}
