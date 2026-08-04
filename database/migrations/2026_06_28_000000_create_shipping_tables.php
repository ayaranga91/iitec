<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('type', ['pickup', 'delivery']);
            $table->decimal('base_cost', 10, 2)->default(0);
            $table->decimal('free_from', 10, 2)->nullable();
            $table->string('estimated_time')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('shipping_zones', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('department');
            $table->string('province')->nullable();
            $table->string('district')->nullable();
            $table->decimal('cost', 10, 2)->default(0);
            $table->decimal('free_from', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('shipping_method_id')->nullable()->after('customer_id')->constrained('shipping_methods')->nullOnDelete();
            $table->string('shipping_method_name')->nullable()->after('delivery_method');
            $table->foreignId('shipping_zone_id')->nullable()->after('shipping_method_id')->constrained('shipping_zones')->nullOnDelete();
            $table->string('shipping_zone_name')->nullable()->after('shipping_method_name');
            $table->string('delivery_estimate')->nullable()->after('shipping_zone_name');
        });

        $now = now();

        DB::table('shipping_methods')->insert([
            [
                'name' => 'Recojo en tienda',
                'slug' => 'recojo-en-tienda',
                'description' => 'Retira tu pedido en nuestro punto de entrega coordinado.',
                'type' => 'pickup',
                'base_cost' => 0,
                'free_from' => null,
                'estimated_time' => 'Listo el mismo dia',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Delivery estandar',
                'slug' => 'delivery-estandar',
                'description' => 'Entrega a domicilio con cobertura por zonas.',
                'type' => 'delivery',
                'base_cost' => 15,
                'free_from' => 300,
                'estimated_time' => '24 a 72 horas habiles',
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('shipping_zones')->insert([
            [
                'name' => 'Lima Metropolitana',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => null,
                'cost' => 12,
                'free_from' => 250,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('shipping_method_id');
            $table->dropConstrainedForeignId('shipping_zone_id');
            $table->dropColumn([
                'shipping_method_name',
                'shipping_zone_name',
                'delivery_estimate',
            ]);
        });

        Schema::dropIfExists('shipping_zones');
        Schema::dropIfExists('shipping_methods');
    }
};
