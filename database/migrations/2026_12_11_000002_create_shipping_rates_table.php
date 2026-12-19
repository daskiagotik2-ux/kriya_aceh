<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->string('destination_city');
            $table->string('courier');
            $table->unsignedBigInteger('first_kg_fee');
            $table->unsignedBigInteger('additional_kg_fee')->default(0);
            $table->string('provider')->default('database');
            $table->string('provider_destination_id')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->unique(['destination_city', 'courier']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('shipping_rate_id')->nullable()->after('shipping_cost')->constrained('shipping_rates')->nullOnDelete();
            $table->string('shipping_city')->nullable()->after('shipping_address');
            $table->unsignedInteger('shipping_weight_grams')->default(0)->after('shipping_city');
            $table->unsignedBigInteger('shipping_first_kg_fee')->default(0)->after('shipping_weight_grams');
            $table->unsignedBigInteger('shipping_additional_kg_fee')->default(0)->after('shipping_first_kg_fee');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('shipping_rate_id');
            $table->dropColumn([
                'shipping_city',
                'shipping_weight_grams',
                'shipping_first_kg_fee',
                'shipping_additional_kg_fee',
            ]);
        });

        Schema::dropIfExists('shipping_rates');
    }
};
