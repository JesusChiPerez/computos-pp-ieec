<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actas_mrv', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paquete_id')->nullable()->references('id')->on('paquetes')->onDelete('no action');
            $table->foreignId('mrv_id')->nullable()->references('id')->on('mrvs')->onDelete('no action');
            $table->foreignId('grupo_trabajo_id')->nullable()->references('id')->on('grupos_trabajo')->onDelete('no action');
            $table->foreignId('capturado_por_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->integer('votos_proyecto_1')->default(0);
            $table->integer('votos_proyecto_2')->default(0);
            $table->integer('votos_proyecto_3')->default(0);
            $table->integer('votos_proyecto_4')->default(0);
            $table->integer('votos_proyecto_5')->default(0);
            $table->integer('votos_proyecto_6')->default(0);
            $table->integer('votos_proyecto_7')->default(0);
            $table->integer('votos_proyecto_8')->default(0);
            $table->integer('votos_proyecto_9')->default(0);
            $table->integer('votos_proyecto_10')->default(0);
            $table->integer('votos_nulos')->default(0);
            $table->integer('votos_validos')->default(0);
            $table->integer('total_votantes')->default(0);
            $table->boolean('requiere_recuento')->default(false);
            $table->boolean('acta_encontrada')->default(true);
            $table->enum('tipo_acta', ['jornada', 'levantada_consejo'])->default('jornada');
            $table->timestamp('hora_captura')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actas_mrv');
    }
};