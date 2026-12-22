<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TeamSeeder::class,
            Euro2024Seeder::class,
            WomensWorldCup2027Seeder::class,
        ]);
    }
}
