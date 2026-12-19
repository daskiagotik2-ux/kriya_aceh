<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_images', function (Blueprint $table) {
            $table->string('thumbnail_path')->nullable()->after('path');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['category_id', 'is_active'], 'products_category_active_index');
            $table->index(['seller_profile_id', 'is_active'], 'products_seller_active_index');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE products ADD FULLTEXT products_name_description_fulltext (name, description)');
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE products DROP INDEX products_name_description_fulltext');
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_category_active_index');
            $table->dropIndex('products_seller_active_index');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->dropColumn('thumbnail_path');
        });
    }
};
