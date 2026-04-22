<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_bodega', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paquete_id')->nullable()->references('id')->on('paquetes')->onDelete('no action');
            $table->foreignId('registrado_por_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->enum('tipo_movimiento', ['entrada', 'salida_gt', 'retorno_gt', 'salida_final']);
            $table->foreignId('grupo_trabajo_id')->nullable()->references('id')->on('grupos_trabajo')->onDelete('no action');
            $table->timestamp('hora_movimiento');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_bodega');
    }
};