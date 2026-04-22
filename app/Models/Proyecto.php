<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = 'proyectos';
    protected $fillable = [
        'municipio_id', 'nombre', 'descripcion',
        'numero_proyecto', 'activo'
    ];

    public function municipio() {
        return $this->belongsTo(Municipio::class);
    }

    public function computosMunicipales() {
        return $this->hasMany(ComputoMunicipal::class, 'proyecto_ganador_id');
    }
}