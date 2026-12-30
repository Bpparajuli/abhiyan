<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            DestinationSeeder::class,
            PackageSeeder::class,
            TravelSeeder::class,
            TestimonialSeeder::class,
            ContentSeeder::class,
            LegalPagesSeeder::class,
            AccountSeeder::class,
            ChartOfAccountSeeder::class,
        ]);
    }
}
