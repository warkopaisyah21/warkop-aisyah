<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('cold_price')->nullable()->after('price');
        });
        DB::table('products')
            ->where('category', 'Minuman')
            ->whereNull('cold_price')
            ->update(['cold_price' => DB::raw('price + 2000')]);

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('temperature', 10)->nullable()->after('product_name');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('temperature');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('cold_price');
        });
    }
};
