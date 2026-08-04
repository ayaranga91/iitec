<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('short_description', 255)->nullable()->after('slug');
            $table->longText('icon_svg')->nullable()->after('short_description');
            $table->string('color', 20)->nullable()->after('icon_svg');
            $table->string('image_menu')->nullable()->after('image');
            $table->string('banner')->nullable()->after('image_menu');
            $table->boolean('show_in_menu')->default(true)->after('is_active');
            $table->boolean('show_in_home')->default(false)->after('show_in_menu');
            $table->unsignedInteger('menu_order')->default(0)->after('show_in_home');
            $table->unsignedInteger('home_order')->default(0)->after('menu_order');
            $table->string('featured_level', 20)->default('normal')->after('home_order');
            $table->string('button_text', 50)->nullable()->after('featured_level');
            $table->string('button_url')->nullable()->after('button_text');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn([
                'short_description',
                'icon_svg',
                'color',
                'image_menu',
                'banner',
                'show_in_menu',
                'show_in_home',
                'menu_order',
                'home_order',
                'featured_level',
                'button_text',
                'button_url',
            ]);
        });
    }
};
