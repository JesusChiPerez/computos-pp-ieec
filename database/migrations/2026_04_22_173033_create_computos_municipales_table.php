<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('computos_municipales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('municipio_id')->nullable()->references('id')->on('municipios')->onDelete('no action');
            $table->foreignId('verificado_presidencia_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->foreignId('verificado_secretaria_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->integer('total_votos_proyecto_1')->default(0);
            $table->integer('total_votos_proyecto_2')->default(0);
            $table->integer('total_votos_proyecto_3')->default(0);
            $table->integer('total_votos_proyecto_4')->default(0);
            $table->integer('total_votos_proyecto_5')->default(0);
            $table->integer('total_votos_proyecto_6')->default(0);
            $table->integer('total_votos_proyecto_7')->default(0);
            $table->integer('total_votos_proyecto_8')->default(0);
            $table->integer('total_votos_proyecto_9')->default(0);
            $table->integer('total_votos_proyecto_10')->default(0);
            $table->integer('total_votos_nulos')->default(0);
            $table->integer('total_votantes')->default(0);
            $table->foreignId('proyecto_ganador_id')->nullable()->references('id')->on('proyectos')->onDelete('no action');
            $table->boolean('hay_empate')->default(false);
            $table->enum('estado', ['pendiente', 'en_verificacion', 'verificado', 'cerrado'])->default('pendiente');
            $table->timestamp('hora_inicio_computo')->nullable();
            $table->timestamp('hora_cierre_computo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('computos_municipales');
    }
};