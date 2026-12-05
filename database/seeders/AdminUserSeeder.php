<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // admin credential 
        $email = config('portfolio.admin_email') ?: 'aibraintechnologies@gmail.com';
        $password = config('portfolio.admin_password') ?: 'password'; // default for local; set ADMIN_PASSWORD in production

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD not set in .env: admin user skipped.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => config('portfolio.admin_name'), 'password' => $password],
        );
    }
}
