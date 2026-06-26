<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('customer_email');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('document_type', 10)->nullable()->after('last_name');
            $table->string('document_number')->nullable()->after('document_type');
            $table->string('phone')->nullable()->after('document_number');
            $table->string('delivery_method', 30)->nullable()->after('phone');
            $table->string('payment_method', 40)->nullable()->after('delivery_method');
            $table->string('department')->nullable()->after('payment_method');
            $table->string('province')->nullable()->after('department');
            $table->string('district')->nullable()->after('province');
            $table->string('address_line_1')->nullable()->after('district');
            $table->string('reference')->nullable()->after('address_line_1');
            $table->timestamp('confirmed_at')->nullable()->after('placed_at');
            $table->timestamp('cancelled_at')->nullable()->after('confirmed_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'document_type',
                'document_number',
                'phone',
                'delivery_method',
                'payment_method',
                'department',
                'province',
                'district',
                'address_line_1',
                'reference',
                'confirmed_at',
                'cancelled_at',
            ]);
        });
    }
};
