<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('ci', 15)->unique();
            $table->string('dpto', 2);
            $table->string('nombre', 50);
            $table->string('paterno', 50);
            $table->string('materno', 50);
            $table->date('fecha_nac');
            $table->string('correo', 100)->nullable();
            $table->string('celular', 15);
            $table->string('foto')->nullable();
            $table->date('fecha_reg');
            $table->string('estado', 10)->default('ACTIVO');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};