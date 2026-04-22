<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrupoTrabajo extends Model
{
    protected $table = 'grupos_trabajo';

    protected $fillable = [
        'nombre', 'municipio_id', 'consejeria_user_id',
        'auxiliar_captura_user_id', 'auxiliar_recuento_user_id',
        'estado', 'hora_inicio', 'hora_cierre'
    ];

    protected $casts = [
        'hora_inicio' => 'datetime',
        'hora_cierre' => 'datetime',
    ];

    public function municipio() {
        return $this->belongsTo(Municipio::class);
    }

    public function consejeria() {
        return $this->belongsTo(User::class, 'consejeria_user_id');
    }

    public function auxiliarCaptura() {
        return $this->belongsTo(User::class, 'auxiliar_captura_user_id');
    }

    public function auxiliarRecuento() {
        return $this->belongsTo(User::class, 'auxiliar_recuento_user_id');
    }

    public function paquetes() {
        return $this->hasMany(Paquete::class);
    }

    public function actasMrv() {
        return $this->hasMany(ActaMrv::class);
    }

    public function actaCircunstanciada() {
        return $this->hasOne(ActaCircunstanciadaGt::class);
    }

    public function recuentos() {
        return $this->hasMany(Recuento::class);
    }
}