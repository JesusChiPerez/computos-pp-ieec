<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('municipios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('clave', 10)->unique();
            $table->integer('total_mrvs_esperadas')->default(0);
            $table->integer('total_paquetes_esperados')->default(0);
            $table->enum('fase_actual', ['espera', 'recepcion', 'bodega', 'escrutinio', 'computo', 'cerrado'])->default('espera');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('municipios');
    }
};