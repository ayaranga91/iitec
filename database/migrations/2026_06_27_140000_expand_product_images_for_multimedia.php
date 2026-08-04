<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_images', function (Blueprint $table) {
            $table->string('type', 30)->default('image')->after('product_id');
            $table->string('url')->nullable()->after('path');
            $table->string('thumbnail')->nullable()->after('url');
            $table->string('title')->nullable()->after('alt_text');
            $table->boolean('status')->default(true)->after('is_primary');
        });
    }

    public function down(): void
    {
        Schema::table('product_images', function (Blueprint $table) {
            $table->dropColumn(['type', 'url', 'thumbnail', 'title', 'status']);
        });
    }
};
