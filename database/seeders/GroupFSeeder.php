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
            $new_group_f->save();
        }
    }
}
