<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->unsignedInteger('quota_total')->nullable();
            $table->unsignedInteger('quota_remaining')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
        });

        Schema::create('promo_redemptions', function (Blueprint $table) {
            $table->id();
            $table->string('campaign_key');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->unique(['campaign_key', 'user_id']);
        });

        $now = now();
        DB::table('promo_campaigns')->insert([
            ['key' => 'songket', 'quota_total' => 50, 'quota_remaining' => 12, 'ends_at' => $now->copy()->addDays(7)->endOfDay(), 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'bordir', 'quota_total' => 100, 'quota_remaining' => 100, 'ends_at' => null, 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'anyaman', 'quota_total' => null, 'quota_remaining' => null, 'ends_at' => $now->copy()->addDays(3)->endOfDay(), 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'souvenir', 'quota_total' => 50, 'quota_remaining' => 50, 'ends_at' => null, 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'rencong', 'quota_total' => 25, 'quota_remaining' => 25, 'ends_at' => null, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_redemptions');
        Schema::dropIfExists('promo_campaigns');
    }
};
