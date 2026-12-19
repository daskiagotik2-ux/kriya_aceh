<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedTinyInteger('discount_percent')->nullable();
            $table->timestamp('discount_starts_at')->nullable();
            $table->timestamp('discount_ends_at')->nullable();
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->text('seller_reply')->nullable();
            $table->timestamp('seller_replied_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['seller_reply', 'seller_replied_at']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['discount_percent', 'discount_starts_at', 'discount_ends_at']);
        });
    }
};
