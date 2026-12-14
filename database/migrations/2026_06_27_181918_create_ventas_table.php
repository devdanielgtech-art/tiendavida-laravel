<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->date('ve_fecha_venta');
            $table->decimal('ve_precio_venta', 10, 2);
            $table->string('ve_metodo_pago', 20)->nullable();
            $table->string('ve_nro_factura', 50)->nullable();
            $table->text('ve_obs')->nullable();
            $table->string('ve_estado', 10)->default('ACTIVO');
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};