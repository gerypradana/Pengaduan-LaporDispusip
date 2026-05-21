<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database untuk testing
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ReportSeeder::class,
        ]);
    }
}