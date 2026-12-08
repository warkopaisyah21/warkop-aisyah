<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')->where('category', 'Kopi')->update(['category' => 'Minuman']);
    }

    public function down(): void
    {
        DB::table('products')->where('name', 'Kopi Hitam')->update(['category' => 'Kopi']);
        DB::table('products')->where('name', 'Es Kopi Susu')->update(['category' => 'Kopi']);
    }
};