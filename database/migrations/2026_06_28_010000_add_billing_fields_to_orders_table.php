<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('tipo_comprobante', 20)->nullable()->after('customer_email');
            $table->string('tipo_documento', 20)->nullable()->after('tipo_comprobante');
            $table->string('numero_documento', 30)->nullable()->after('tipo_documento');
            $table->string('razon_social')->nullable()->after('numero_documento');
            $table->string('nombre_comercial')->nullable()->after('razon_social');
            $table->string('direccion_fiscal')->nullable()->after('nombre_comercial');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_comprobante',
                'tipo_documento',
                'numero_documento',
                'razon_social',
                'nombre_comercial',
                'direccion_fiscal',
            ]);
        });
    }
};
