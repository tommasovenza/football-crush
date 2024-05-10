<?php

namespace Database\Seeders;

use App\Models\GroupA;
use App\Models\GroupB;
use App\Models\GroupC;
use App\Models\GroupD;
use App\Models\GroupE;
use App\Models\GroupF;
use Illuminate\Database\Seeder;
// use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            GroupASeeder::class,
            GroupBSeeder::class,
            GroupCSeeder::class,
            GroupDSeeder::class,
            GroupESeeder::class,
            GroupFSeeder::class,
            MatchesPlayedSeeder::class,
        ]);
    }
}
