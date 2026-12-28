<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            TravelSeeder::class,
            ContentSeeder::class,
            LegalPagesSeeder::class,
            AccountSeeder::class,
            ChartOfAccountSeeder::class,
        ]);
    }
}
