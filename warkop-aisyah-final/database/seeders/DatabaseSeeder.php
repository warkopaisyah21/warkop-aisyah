<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ProductSeeder::class);

        $adminEmail = trim((string) env('WARKOP_ADMIN_EMAIL', 'admin@warkop.test')) ?: 'admin@warkop.test';

        if (! User::where('email', $adminEmail)->exists()) {
            $password = (string) env('WARKOP_ADMIN_PASSWORD', '');

            if (strlen($password) < 12
                || ! preg_match('/[A-Z]/', $password)
                || ! preg_match('/[a-z]/', $password)
                || ! preg_match('/\d/', $password)
                || ! preg_match('/[^A-Za-z0-9]/', $password)) {
                throw new \RuntimeException('Set WARKOP_ADMIN_PASSWORD to a unique password with at least 12 characters, upper/lowercase letters, a number, and a symbol before seeding.');
            }

            User::create([
                'name' => 'Admin Warkop',
                'email' => $adminEmail,
                'password' => $password,
                'role' => 'admin',
            ]);
        }
    }
}
