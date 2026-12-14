<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'shopee_url')) {
                $table->string('shopee_url', 500)->nullable()->after('selling_price');
            }

            if (! Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable()->after('min_stock');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = array_filter(
                ['shopee_url', 'description'],
                fn (string $column) => Schema::hasColumn('products', $column)
            );

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};