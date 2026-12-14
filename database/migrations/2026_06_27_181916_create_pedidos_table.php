<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('cliente_nombre', 100);
            $table->string('cliente_telefono', 20);
            $table->string('cliente_direccion', 200)->nullable();
            $table->text('productos');
            $table->decimal('total', 10, 2);
            $table->string('estado', 20)->default('pendiente');
            $table->text('observacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};