<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReciboPaquete extends Model
{
    protected $table = 'recibos_paquete';
    protected $fillable = [
        'paquete_id', 'grupo_trabajo_id', 'generado_por_user_id',
        'estado_paquete', 'observaciones',
        'hora_traslado_bodega', 'copia_entregada_acopio'
    ];

    protected $casts = [
        'hora_traslado_bodega'    => 'datetime',
        'copia_entregada_acopio'  => 'boolean',
    ];

    public function paquete() {
        return $this->belongsTo(Paquete::class);
    }

    public function grupoTrabajo() {
        return $this->belongsTo(GrupoTrabajo::class);
    }

    public function generadoPor() {
        return $this->belongsTo(User::class, 'generado_por_user_id');
    }
}