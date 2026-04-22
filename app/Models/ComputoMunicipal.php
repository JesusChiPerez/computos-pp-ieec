<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComputoMunicipal extends Model
{
    protected $table = 'computos_municipales';

    protected $fillable = [
        'municipio_id', 'verificado_presidencia_user_id',
        'verificado_secretaria_user_id',
        'total_votos_proyecto_1', 'total_votos_proyecto_2',
        'total_votos_proyecto_3', 'total_votos_proyecto_4',
        'total_votos_proyecto_5', 'total_votos_proyecto_6',
        'total_votos_proyecto_7', 'total_votos_proyecto_8',
        'total_votos_proyecto_9', 'total_votos_proyecto_10',
        'total_votos_nulos', 'total_votantes',
        'proyecto_ganador_id', 'hay_empate', 'estado',
        'hora_inicio_computo', 'hora_cierre_computo'
    ];

    protected $casts = [
        'hay_empate'          => 'boolean',
        'hora_inicio_computo' => 'datetime',
        'hora_cierre_computo' => 'datetime',
    ];

    public function municipio() {
        return $this->belongsTo(Municipio::class);
    }

    public function proyectoGanador() {
        return $this->belongsTo(Proyecto::class, 'proyecto_ganador_id');
    }

    public function verificadoPorPresidencia() {
        return $this->belongsTo(User::class, 'verificado_presidencia_user_id');
    }

    public function verificadoPorSecretaria() {
        return $this->belongsTo(User::class, 'verificado_secretaria_user_id');
    }

    public function constancia() {
        return $this->hasOne(Constancia::class);
    }
}