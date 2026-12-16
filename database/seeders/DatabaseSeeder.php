<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database safely (non-destructive).
     */
    public function run(): void
    {
        $this->call([
            RitmeDemoDataSeeder::class,
            RitmeDemoPasswordSeeder::class,
        ]);
    }
}
