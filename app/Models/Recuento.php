<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recuento extends Model
{
    protected $table = 'recuentos';
    protected $fillable = [
        'paquete_id', 'acta_mrv_id', 'grupo_trabajo_id',
        'supervisado_por_user_id', 'causa', 'descripcion_causa',
        'votos_proyecto_1', 'votos_proyecto_2', 'votos_proyecto_3',
        'votos_proyecto_4', 'votos_proyecto_5', 'votos_proyecto_6',
        'votos_proyecto_7', 'votos_proyecto_8', 'votos_proyecto_9',
        'votos_proyecto_10', 'votos_nulos', 'votos_validos',
        'hora_inicio_recuento', 'hora_fin_recuento'
    ];

    protected $casts = [
        'hora_inicio_recuento' => 'datetime',
        'hora_fin_recuento'    => 'datetime',
    ];

    public function paquete() {
        return $this->belongsTo(Paquete::class);
    }

    public function actaMrv() {
        return $this->belongsTo(ActaMrv::class);
    }

    public function grupoTrabajo() {
        return $this->belongsTo(GrupoTrabajo::class);
    }

    public function supervisadoPor() {
        return $this->belongsTo(User::class, 'supervisado_por_user_id');
    }
}