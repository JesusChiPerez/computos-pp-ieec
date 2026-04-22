<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paquetes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('municipio_id')->nullable()->references('id')->on('municipios')->onDelete('no action');
            $table->foreignId('mrv_id')->nullable()->references('id')->on('mrvs')->onDelete('no action');
            $table->foreignId('grupo_trabajo_id')->nullable()->references('id')->on('grupos_trabajo')->onDelete('no action');
            $table->integer('numero_paquete')->default(1);
            $table->enum('estado', [
                'en_transito',
                'recibido',
                'en_bodega',
                'asignado_gt',
                'en_escrutinio',
                'devuelto_bodega',
                'computado'
            ])->default('en_transito');
            $table->boolean('con_alteracion')->default(false);
            $table->text('observaciones_recepcion')->nullable();
            $table->timestamp('hora_recepcion')->nullable();
            $table->timestamp('hora_entrada_bodega')->nullable();
            $table->timestamp('hora_salida_bodega')->nullable();
            $table->timestamp('hora_entrada_gt')->nullable();
            $table->timestamp('hora_devolucion_bodega')->nullable();
            $table->foreignId('recibido_por_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paquetes');
    }
};