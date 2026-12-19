<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropUnique('cart_items_cart_id_product_id_unique');
            $table->foreignId('product_variant_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unique(['cart_id', 'product_id', 'product_variant_id'], 'cart_items_cart_product_variant_unique');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('variant_label', 120)->nullable();
        });
    }

    public function down(): void
    {
        $duplicateGroups = DB::table('cart_items')
            ->select('cart_id', 'product_id')
            ->groupBy('cart_id', 'product_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicateGroups as $group) {
            $items = DB::table('cart_items')
                ->where('cart_id', $group->cart_id)
                ->where('product_id', $group->product_id)
                ->orderBy('id')
                ->get();
            $keep = $items->first();
            DB::table('cart_items')->whereIn('id', $items->skip(1)->pluck('id'))->delete();
            DB::table('cart_items')->where('id', $keep->id)->update([
                'quantity' => $items->sum('quantity'),
            ]);
        }

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('variant_label');
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropUnique('cart_items_cart_product_variant_unique');
            $table->dropForeign(['product_variant_id']);
            $table->dropColumn('product_variant_id');
            $table->unique(['cart_id', 'product_id']);
        });
    }
};
