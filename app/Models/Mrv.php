<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mrv extends Model
{
    protected $table = 'mrvs';
    protected $fillable = [
        'municipio_id', 'clave', 'ubicacion',
        'total_paquetes', 'estado'
    ];

    public function municipio() {
        return $this->belongsTo(Municipio::class);
    }

    public function paquetes() {
        return $this->hasMany(Paquete::class);
    }

    public function actasMrv() {
        return $this->hasMany(ActaMrv::class);
    }
}