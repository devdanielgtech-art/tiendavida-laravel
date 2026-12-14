<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('producto_marca', 50);
            $table->string('producto_modelo', 100);
            $table->text('producto_descripcion')->nullable();
            $table->integer('producto_anio')->nullable();
            $table->string('producto_color', 30)->nullable();
            $table->decimal('producto_precio', 10, 2);
            $table->integer('producto_cantidad')->default(0);
            $table->string('producto_imagen')->nullable();
            $table->string('producto_estado', 20)->default('ACTIVO');
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};