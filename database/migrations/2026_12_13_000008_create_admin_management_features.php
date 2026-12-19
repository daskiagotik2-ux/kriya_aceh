<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promo_campaigns', function (Blueprint $table) {
            $table->string('name', 150)->default('');
            $table->string('category', 150)->default('');
            $table->json('category_slugs')->nullable();
            $table->string('badge', 160)->default('');
            $table->text('description')->nullable();
            $table->string('limit_label', 160)->default('');
            $table->string('type', 32)->default('percent');
            $table->unsignedInteger('value')->nullable();
            $table->string('quota_mode', 24)->default('none');
            $table->unsignedInteger('minimum_quantity')->nullable();
            $table->string('image')->nullable();
            $table->string('theme', 24)->default('dark');
            $table->boolean('is_active')->default(true);
        });

        foreach (config('promotions.campaigns', []) as $key => $campaign) {
            DB::table('promo_campaigns')->where('key', $key)->update([
                'name' => $campaign['name'],
                'category' => $campaign['category'],
                'category_slugs' => json_encode($campaign['category_slugs']),
                'badge' => $campaign['badge'],
                'description' => $campaign['description'],
                'limit_label' => $campaign['limit_label'],
                'type' => $campaign['type'],
                'value' => $campaign['value'] ?? null,
                'quota_mode' => $campaign['quota_mode'],
                'minimum_quantity' => $campaign['minimum_quantity'] ?? null,
                'image' => $campaign['image'] ?? null,
                'theme' => $campaign['theme'] ?? 'dark',
            ]);
        }

        Schema::table('products', function (Blueprint $table) {
            $table->text('moderation_note')->nullable();
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->boolean('is_visible')->default(true);
            $table->text('moderation_note')->nullable();
        });

        Schema::create('homepage_banners', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->text('subtitle');
            $table->string('image_path');
            $table->string('button_text', 80);
            $table->string('button_url', 500);
            $table->boolean('is_active')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->string('contact_email')->nullable();
            $table->string('contact_whatsapp', 40)->nullable();
            $table->string('contact_address', 255)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_account_name', 150)->nullable();
            $table->string('bank_account_number', 100)->nullable();
            $table->string('qris_image_url', 500)->nullable();
            $table->timestamps();
        });
        DB::table('site_settings')->insert([
            'id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::create('admin_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 160);
            $table->string('subject_type', 100);
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('properties')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['subject_type', 'subject_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_activity_logs');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('homepage_banners');

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['is_visible', 'moderation_note']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('moderation_note');
        });

        Schema::table('promo_campaigns', function (Blueprint $table) {
            $table->dropColumn([
                'name', 'category', 'category_slugs', 'badge', 'description',
                'limit_label', 'type', 'value', 'quota_mode', 'minimum_quantity',
                'image', 'theme', 'is_active',
            ]);
        });
    }
};
