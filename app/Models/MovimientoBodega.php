<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoBodega extends Model
{
    protected $table = 'movimientos_bodega';
    protected $fillable = [
        'paquete_id', 'registrado_por_user_id', 'tipo_movimiento',
        'grupo_trabajo_id', 'hora_movimiento', 'observaciones'
    ];

    protected $casts = [
        'hora_movimiento' => 'datetime',
    ];

    public function paquete() {
        return $this->belongsTo(Paquete::class);
    }

    public function registradoPor() {
        return $this->belongsTo(User::class, 'registrado_por_user_id');
    }

    public function grupoTrabajo() {
        return $this->belongsTo(GrupoTrabajo::class);
    }
}