<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('supplier_name')->nullable()->after('cost_price');
            $table->string('supplier_phone', 60)->nullable()->after('supplier_name');
            $table->string('supplier_whatsapp', 60)->nullable()->after('supplier_phone');
            $table->string('supplier_website')->nullable()->after('supplier_whatsapp');
            $table->string('supplier_product_url')->nullable()->after('supplier_website');
            $table->text('supplier_note')->nullable()->after('supplier_product_url');
            $table->decimal('supplier_cost', 12, 2)->nullable()->after('supplier_note');
            $table->timestamp('last_supplier_update_at')->nullable()->after('supplier_cost');
            $table->decimal('profit_percentage', 8, 2)->nullable()->after('last_supplier_update_at');
            $table->decimal('calculated_price', 12, 2)->nullable()->after('profit_percentage');
            $table->boolean('manual_price_override')->default(false)->after('calculated_price');
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->decimal('cost_price', 12, 2)->nullable()->after('sale_price');
            $table->decimal('profit_percentage', 8, 2)->nullable()->after('cost_price');
            $table->decimal('calculated_price', 12, 2)->nullable()->after('profit_percentage');
            $table->boolean('manual_price_override')->default(false)->after('calculated_price');
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn([
                'cost_price',
                'profit_percentage',
                'calculated_price',
                'manual_price_override',
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'supplier_name',
                'supplier_phone',
                'supplier_whatsapp',
                'supplier_website',
                'supplier_product_url',
                'supplier_note',
                'supplier_cost',
                'last_supplier_update_at',
                'profit_percentage',
                'calculated_price',
                'manual_price_override',
            ]);
        });
    }
};
