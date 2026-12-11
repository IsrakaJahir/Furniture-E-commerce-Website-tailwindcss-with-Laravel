<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with the furniture catalogue.
     */
    public function run(): void
    {
        $this->call(ProductSeeder::class);
    }
}
