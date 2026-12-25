<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            StatisticsSeeder::class,
            CategorySeeder::class,
            BannerSeeder::class,
            TeamMemberSeeder::class,
            PrestasiSeeder::class,
            EventSeeder::class,
        ]);
    }
}
