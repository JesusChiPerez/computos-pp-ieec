<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mrvs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('municipio_id')->constrained('municipios')->onDelete('cascade');
            $table->string('clave', 20)->unique();
            $table->string('ubicacion', 200)->nullable();
            $table->integer('total_paquetes')->default(1);
            $table->enum('estado', ['pendiente', 'recibida', 'en_bodega', 'en_gt', 'computada'])->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mrvs');
    }
};