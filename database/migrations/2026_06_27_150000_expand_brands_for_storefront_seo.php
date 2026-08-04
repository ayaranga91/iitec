<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->string('banner')->nullable()->after('logo');
            $table->text('short_description')->nullable()->after('description');
            $table->string('country', 120)->nullable()->after('website');
            $table->boolean('show_in_home')->default(false)->after('is_active');
            $table->boolean('show_in_menu')->default(false)->after('show_in_home');
            $table->unsignedInteger('home_order')->default(0)->after('show_in_menu');
            $table->string('color', 30)->nullable()->after('home_order');
        });
    }

    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn([
                'banner',
                'short_description',
                'country',
                'show_in_home',
                'show_in_menu',
                'home_order',
                'color',
            ]);
        });
    }
};
