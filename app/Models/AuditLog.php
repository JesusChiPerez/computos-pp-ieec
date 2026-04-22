<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';
    protected $fillable = [
        'user_id', 'accion', 'modulo', 'entidad_tipo',
        'entidad_id', 'datos_anteriores', 'datos_nuevos',
        'ip_address', 'user_agent', 'realizado_en'
    ];

    protected $casts = [
        'datos_anteriores' => 'array',
        'datos_nuevos'     => 'array',
        'realizado_en'     => 'datetime',
    ];

    public function usuario() {
        return $this->belongsTo(User::class, 'user_id');
    }
}