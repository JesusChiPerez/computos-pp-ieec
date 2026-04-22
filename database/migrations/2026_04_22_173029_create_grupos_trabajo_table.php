<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupos_trabajo', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->foreignId('municipio_id')->nullable()->constrained('municipios')->onDelete('set null');
            $table->foreignId('consejeria_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->foreignId('auxiliar_captura_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->foreignId('auxiliar_recuento_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->enum('estado', ['disponible', 'recepcion', 'escrutinio', 'en_espera', 'cerrado'])->default('disponible');
            $table->timestamp('hora_inicio')->nullable();
            $table->timestamp('hora_cierre')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grupos_trabajo');
    }
};