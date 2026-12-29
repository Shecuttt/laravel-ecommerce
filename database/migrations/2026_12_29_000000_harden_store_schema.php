<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('password');
            $table->unique('google_id');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('price')->change();
            $table->unsignedInteger('stock')->default(0)->change();
            $table->foreign('category_id')->references('id')->on('categories')->restrictOnDelete();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->unsignedBigInteger('total_amount')->change();
            $table->string('recipient_name')->default('')->after('status');
            $table->string('phone', 20)->nullable()->after('recipient_name');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->uuid('product_id')->nullable()->change();
            $table->string('product_name')->default('')->after('product_id');
            $table->unsignedBigInteger('unit_price')->change();
            $table->foreign('product_id')->references('id')->on('products')->nullOnDelete();
        });

        DB::table('orders')->update([
            'recipient_name' => DB::raw('(select name from users where users.id = orders.user_id)'),
        ]);

        DB::table('order_items')->update([
            'product_name' => DB::raw('(select name from products where products.id = order_items.product_id)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('product_name');
            $table->uuid('product_id')->nullable(false)->change();
            $table->decimal('unit_price', 10, 2)->change();
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['recipient_name', 'phone']);
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->decimal('total_amount', 10, 2)->change();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->change();
            $table->integer('stock')->default(0)->change();
            $table->foreign('category_id')->references('id')->on('categories')->cascadeOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn('is_admin');
        });
    }
};
