<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('constancias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('municipio_id')->nullable()->references('id')->on('municipios')->onDelete('no action');
            $table->foreignId('computo_municipal_id')->nullable()->references('id')->on('computos_municipales')->onDelete('no action');
            $table->foreignId('firmada_presidencia_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->foreignId('firmada_secretaria_user_id')->nullable()->references('id')->on('users')->onDelete('no action');
            $table->text('proyectos_ganadores');
            $table->boolean('hay_empate')->default(false);
            $table->string('folio', 50)->unique();
            $table->enum('estado', ['generada', 'firmada', 'remitida'])->default('generada');
            $table->timestamp('hora_expedicion')->nullable();
            $table->timestamp('hora_remision')->nullable();
            $table->string('acuse_consejo_municipal', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('constancias');
    }
};