<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActaMrv extends Model
{
    protected $table = 'actas_mrv';
        protected $fillable = [
        'paquete_id', 'mrv_id', 'grupo_trabajo_id', 'capturado_por_user_id',
        'votos_proyecto_1', 'votos_proyecto_2', 'votos_proyecto_3',
        'votos_proyecto_4', 'votos_proyecto_5', 'votos_proyecto_6',
        'votos_proyecto_7', 'votos_proyecto_8', 'votos_proyecto_9',
        'votos_proyecto_10', 'votos_nulos', 'votos_validos',
        'total_votantes', 'requiere_recuento', 'acta_encontrada',
        'tipo_acta', 'hora_captura'
    ];

    protected $casts = [
        'requiere_recuento' => 'boolean',
        'acta_encontrada'   => 'boolean',
        'hora_captura'      => 'datetime',
    ];

    public function paquete() {
        return $this->belongsTo(Paquete::class);
    }

    public function mrv() {
        return $this->belongsTo(Mrv::class);
    }

    public function grupoTrabajo() {
        return $this->belongsTo(GrupoTrabajo::class);
    }

    public function capturadoPor() {
        return $this->belongsTo(User::class, 'capturado_por_user_id');
    }

    public function recuentos() {
        return $this->hasMany(Recuento::class);
    }
}