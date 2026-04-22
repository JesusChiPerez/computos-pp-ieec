<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actas_circunstanciadas_gt', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grupo_trabajo_id')->nullable()->references('id')->on('grupos_trabajo')->onDelete('no action');
            $table->foreignId('municipio_id')->nullable()->references('id')->on('municipios')->onDelete('no action');
            $table->foreignId('elaborado_por_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->integer('total_mrvs_procesadas')->default(0);
            $table->integer('total_mrvs_sin_acta')->default(0);
            $table->integer('total_recuentos')->default(0);
            $table->text('observaciones_generales')->nullable();
            $table->enum('estado', ['en_proceso', 'cerrada'])->default('en_proceso');
            $table->timestamp('hora_cierre')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actas_circunstanciadas_gt');
    }
};