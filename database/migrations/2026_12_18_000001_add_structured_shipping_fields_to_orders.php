<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('courier')->nullable()->change();
            $table->string('shipping_province')->nullable();
            $table->string('shipping_district')->nullable();
            $table->string('shipping_village')->nullable();
            $table->string('shipping_postal_code')->nullable();
            $table->string('shipping_method')->nullable();
            $table->unsignedInteger('shipping_fee')->default(0);
            $table->text('seller_note')->nullable();
            $table->timestamp('payment_paid_at')->nullable();
        });
    }

    public function down(): void
    {
        DB::table('orders')->whereNull('courier')->update(['courier' => 'Ambil di Toko']);

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_province',
                'shipping_district',
                'shipping_village',
                'shipping_postal_code',
                'shipping_method',
                'shipping_fee',
                'seller_note',
                'payment_paid_at',
            ]);
            $table->string('courier')->nullable(false)->change();
        });
    }
};
