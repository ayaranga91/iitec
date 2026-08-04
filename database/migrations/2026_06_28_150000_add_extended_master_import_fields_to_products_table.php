<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('model')->nullable()->after('sku');
            $table->string('manual_pdf')->nullable()->after('og_image');
            $table->string('technical_sheet_pdf')->nullable()->after('manual_pdf');

            $table->text('meta_keywords')->nullable()->after('meta_description');
            $table->string('og_title')->nullable()->after('og_image');
            $table->text('og_description')->nullable()->after('og_title');
            $table->string('twitter_title')->nullable()->after('og_description');
            $table->text('twitter_description')->nullable()->after('twitter_title');
            $table->string('robots', 120)->nullable()->after('twitter_description');
            $table->string('primary_keyword')->nullable()->after('robots');
            $table->text('secondary_keywords')->nullable()->after('primary_keyword');
            $table->string('search_intent')->nullable()->after('secondary_keywords');
            $table->string('target_audience')->nullable()->after('search_intent');

            $table->string('primary_image_alt')->nullable()->after('target_audience');
            $table->text('gallery_image_alts')->nullable()->after('primary_image_alt');
            $table->string('image_title')->nullable()->after('gallery_image_alts');

            $table->decimal('weight', 12, 3)->nullable()->after('image_title');
            $table->decimal('height', 12, 3)->nullable()->after('weight');
            $table->decimal('width', 12, 3)->nullable()->after('height');
            $table->decimal('depth', 12, 3)->nullable()->after('width');
            $table->decimal('volume', 12, 3)->nullable()->after('depth');

            $table->unsignedSmallInteger('warranty_months')->nullable()->after('volume');
            $table->text('warranty_text')->nullable()->after('warranty_months');

            $table->string('ean', 60)->nullable()->after('warranty_text');
            $table->string('upc', 60)->nullable()->after('ean');
            $table->string('isbn', 60)->nullable()->after('upc');
            $table->string('mpn', 120)->nullable()->after('isbn');

            $table->string('country_of_origin', 120)->nullable()->after('mpn');
            $table->string('condition_label', 120)->nullable()->after('country_of_origin');
            $table->string('delivery_time')->nullable()->after('condition_label');

            $table->longText('benefits')->nullable()->after('delivery_time');
            $table->longText('why_buy')->nullable()->after('benefits');
            $table->longText('box_contents')->nullable()->after('why_buy');
            $table->longText('applications')->nullable()->after('box_contents');
            $table->longText('frequently_asked_questions')->nullable()->after('applications');

            $table->boolean('is_new')->default(false)->after('is_featured');
            $table->boolean('is_on_sale')->default(false)->after('is_new');
            $table->boolean('is_best_seller')->default(false)->after('is_on_sale');
            $table->unsignedInteger('display_order')->default(0)->after('is_best_seller');

            $table->string('ai_status', 120)->nullable()->after('display_order');
            $table->string('last_review_label')->nullable()->after('ai_status');
            $table->string('content_updated_label')->nullable()->after('last_review_label');
            $table->text('information_source')->nullable()->after('content_updated_label');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'model',
                'manual_pdf',
                'technical_sheet_pdf',
                'meta_keywords',
                'og_title',
                'og_description',
                'twitter_title',
                'twitter_description',
                'robots',
                'primary_keyword',
                'secondary_keywords',
                'search_intent',
                'target_audience',
                'primary_image_alt',
                'gallery_image_alts',
                'image_title',
                'weight',
                'height',
                'width',
                'depth',
                'volume',
                'warranty_months',
                'warranty_text',
                'ean',
                'upc',
                'isbn',
                'mpn',
                'country_of_origin',
                'condition_label',
                'delivery_time',
                'benefits',
                'why_buy',
                'box_contents',
                'applications',
                'frequently_asked_questions',
                'is_new',
                'is_on_sale',
                'is_best_seller',
                'display_order',
                'ai_status',
                'last_review_label',
                'content_updated_label',
                'information_source',
            ]);
        });
    }
};
