<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('payment_deadline_at')->nullable()->index();
            $table->text('payment_rejection_reason')->nullable();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('promo_campaign_key')->nullable()->index();
            $table->unsignedInteger('promo_quota_units')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['promo_campaign_key', 'promo_quota_units']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['payment_deadline_at']);
            $table->dropColumn(['payment_deadline_at', 'payment_rejection_reason']);
        });
    }
};
