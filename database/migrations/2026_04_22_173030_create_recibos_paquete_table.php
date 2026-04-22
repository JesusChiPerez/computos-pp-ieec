<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recibos_paquete', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paquete_id')->nullable()->references('id')->on('paquetes')->onDelete('no action');
            $table->foreignId('grupo_trabajo_id')->nullable()->references('id')->on('grupos_trabajo')->onDelete('no action');
            $table->foreignId('generado_por_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->enum('estado_paquete', ['bueno', 'con_alteracion', 'danado'])->default('bueno');
            $table->text('observaciones')->nullable();
            $table->timestamp('hora_traslado_bodega')->nullable();
            $table->boolean('copia_entregada_acopio')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recibos_paquete');
    }
};