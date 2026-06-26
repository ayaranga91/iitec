<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('offer_price', 10, 2)->nullable()->after('price');
            $table->unsignedInteger('min_stock')->default(0)->after('stock');
            $table->boolean('is_featured')->default(false)->after('is_active');
            $table->string('main_image')->nullable()->after('description');
            $table->string('canonical_url')->nullable()->after('meta_description');
            $table->string('og_image')->nullable()->after('canonical_url');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'offer_price',
                'min_stock',
                'is_featured',
                'main_image',
                'canonical_url',
                'og_image',
            ]);
        });
    }
};
