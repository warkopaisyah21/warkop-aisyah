<?php

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:bootstrap', function () {
    $hasOnlyStarterProducts = OrderItem::doesntExist()
        && Product::withTrashed()->whereNotNull('image_path')->doesntExist()
        && Product::withTrashed()->whereIn('name', ['Es Kopi Susu', 'Es Teh Manis'])->exists()
        && Product::withTrashed()->count() <= 4;

    if (Product::withTrashed()->doesntExist() || $hasOnlyStarterProducts) {
        if ($hasOnlyStarterProducts) {
            Product::withTrashed()->whereIn('name', ['Es Kopi Susu', 'Es Teh Manis'])->forceDelete();
        }
        $this->call('db:seed', ['--class' => ProductSeeder::class, '--force' => true]);
    }

    if (User::doesntExist()) {
        $password = (string) env('WARKOP_ADMIN_PASSWORD', '');
        if ($password !== '') {
            try {
                $this->call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);
            } catch (\Throwable $e) {
                $this->warn('Skipping admin user seed: '.$e->getMessage());
            }
        } else {
            $this->warn('No users found and WARKOP_ADMIN_PASSWORD is not set. Set WARKOP_ADMIN_PASSWORD (12+ chars with upper, lower, number, symbol) in Vercel Environment Variables to create the admin user.');
        }
    }
})->purpose('Ensure initial menu products and optional admin user are seeded');
