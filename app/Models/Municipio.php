<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    protected $table = 'municipios';
    protected $fillable = [
        'nombre', 'clave', 'total_mrvs_esperadas',
        'total_paquetes_esperados', 'fase_actual', 'activo'
    ];

    public function proyectos() {
        return $this->hasMany(Proyecto::class);
    }

    public function mrvs() {
        return $this->hasMany(Mrv::class);
    }

    public function paquetes() {
        return $this->hasMany(Paquete::class);
    }

    public function gruposTrabajo() {
        return $this->hasMany(GrupoTrabajo::class);
    }

    public function computoMunicipal() {
        return $this->hasOne(ComputoMunicipal::class);
    }

    public function constancia() {
        return $this->hasOne(Constancia::class);
    }
}