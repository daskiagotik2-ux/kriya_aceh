<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('seller_profiles') && ! Schema::hasColumn('seller_profiles', 'rejection_reason')) {
            Schema::table('seller_profiles', function (Blueprint $table) {
                $table->text('rejection_reason')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('seller_profiles', 'rejection_reason')) {
            Schema::table('seller_profiles', function (Blueprint $table) {
                $table->dropColumn('rejection_reason');
            });
        }
    }
};
