<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recuentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paquete_id')->nullable()->references('id')->on('paquetes')->onDelete('no action');
            $table->foreignId('acta_mrv_id')->nullable()->references('id')->on('actas_mrv')->onDelete('no action');
            $table->foreignId('grupo_trabajo_id')->nullable()->references('id')->on('grupos_trabajo')->onDelete('no action');
            $table->foreignId('supervisado_por_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->enum('causa', [
                'paquete_con_alteracion',
                'errores_alteraciones_evidentes',
                'acta_ilegible',
                'no_existe_acta',
                'empate_primer_lugar',
                'mas_nulos_que_validos',
                'nulos_mayor_diferencia_1ro_2do'
            ]);
            $table->text('descripcion_causa')->nullable();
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
            $table->timestamp('hora_inicio_recuento')->nullable();
            $table->timestamp('hora_fin_recuento')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recuentos');
    }
};