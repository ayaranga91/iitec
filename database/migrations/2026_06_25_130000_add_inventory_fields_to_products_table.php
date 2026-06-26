<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('stock_max')->nullable()->after('min_stock');
            $table->string('warehouse_location')->nullable()->after('stock_max');
            $table->decimal('cost_price', 10, 2)->nullable()->after('warehouse_location');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stock_max', 'warehouse_location', 'cost_price']);
        });
    }
};
