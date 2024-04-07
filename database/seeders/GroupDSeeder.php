<?php

namespace Database\Seeders;

use App\Models\GroupD;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GroupDSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $teams = ['polonia', 'olanda', 'austria', 'francia'];

        foreach ($teams as $team) {
            $new_group_d = new GroupD();
            $new_group_d->team_name = $team;
            $new_group_d->save();
        }
    }
}
