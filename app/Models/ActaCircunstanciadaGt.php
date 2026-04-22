<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActaCircunstanciadaGt extends Model
{
    protected $table = 'actas_circunstanciadas_gt';

    protected $fillable = [
        'grupo_trabajo_id', 'municipio_id', 'elaborado_por_user_id',
        'total_mrvs_procesadas', 'total_mrvs_sin_acta',
        'total_recuentos', 'observaciones_generales',
        'estado', 'hora_cierre'
    ];

    protected $casts = [
        'hora_cierre' => 'datetime',
    ];

    public function grupoTrabajo() {
        return $this->belongsTo(GrupoTrabajo::class);
    }

    public function municipio() {
        return $this->belongsTo(Municipio::class);
    }

    public function elaboradoPor() {
        return $this->belongsTo(User::class, 'elaborado_por_user_id');
    }
}