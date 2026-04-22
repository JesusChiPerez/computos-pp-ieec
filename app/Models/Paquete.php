<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paquete extends Model
{
    protected $table = 'paquetes';
    protected $fillable = [
        'municipio_id', 'mrv_id', 'grupo_trabajo_id',
        'numero_paquete', 'estado', 'con_alteracion',
        'observaciones_recepcion', 'hora_recepcion',
        'hora_entrada_bodega', 'hora_salida_bodega',
        'hora_entrada_gt', 'hora_devolucion_bodega',
        'recibido_por_user_id'
    ];

    protected $casts = [
        'con_alteracion'        => 'boolean',
        'hora_recepcion'        => 'datetime',
        'hora_entrada_bodega'   => 'datetime',
        'hora_salida_bodega'    => 'datetime',
        'hora_entrada_gt'       => 'datetime',
        'hora_devolucion_bodega'=> 'datetime',
    ];

    public function municipio() {
        return $this->belongsTo(Municipio::class);
    }

    public function mrv() {
        return $this->belongsTo(Mrv::class);
    }

    public function grupoTrabajo() {
        return $this->belongsTo(GrupoTrabajo::class);
    }

    public function recibidoPor() {
        return $this->belongsTo(User::class, 'recibido_por_user_id');
    }

    public function recibo() {
        return $this->hasOne(ReciboPaquete::class);
    }

    public function movimientosBodega() {
        return $this->hasMany(MovimientoBodega::class);
    }

    public function actaMrv() {
        return $this->hasOne(ActaMrv::class);
    }

    public function recuentos() {
        return $this->hasMany(Recuento::class);
    }
}