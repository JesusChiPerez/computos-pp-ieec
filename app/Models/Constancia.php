<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Constancia extends Model
{
    protected $table = 'constancias';
    protected $fillable = [
        'municipio_id', 'computo_municipal_id',
        'firmada_presidencia_user_id', 'firmada_secretaria_user_id',
        'proyectos_ganadores', 'hay_empate', 'folio', 'estado',
        'hora_expedicion', 'hora_remision', 'acuse_consejo_municipal'
    ];

    protected $casts = [
        'hay_empate'      => 'boolean',
        'hora_expedicion' => 'datetime',
        'hora_remision'   => 'datetime',
    ];

    public function municipio() {
        return $this->belongsTo(Municipio::class);
    }

    public function computoMunicipal() {
        return $this->belongsTo(ComputoMunicipal::class);
    }

    public function firmadaPorPresidencia() {
        return $this->belongsTo(User::class, 'firmada_presidencia_user_id');
    }

    public function firmadaPorSecretaria() {
        return $this->belongsTo(User::class, 'firmada_secretaria_user_id');
    }
}