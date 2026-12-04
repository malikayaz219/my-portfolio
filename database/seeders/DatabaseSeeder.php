<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingSeeder::class,
            ServiceSeeder::class,
            ProjectSeeder::class,
            FaqSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
