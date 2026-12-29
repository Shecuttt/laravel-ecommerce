<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_areas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->unique();
            $table->unsignedBigInteger('shipping_fee');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Nama dan ongkir disalin ke pesanan, jadi wilayah boleh diubah atau dihapus kapan saja.
        Schema::table('orders', function (Blueprint $table) {
            $table->string('delivery_area_name')->nullable()->after('shipping_address');
            $table->unsignedBigInteger('shipping_fee')->default(0)->after('delivery_area_name');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['delivery_area_name', 'shipping_fee']);
        });

        Schema::dropIfExists('delivery_areas');
    }
};
