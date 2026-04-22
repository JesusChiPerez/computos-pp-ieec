<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    public static function registrar(
        string $accion,
        string $modulo,
        ?string $entidadTipo = null,
        ?int $entidadId = null,
        ?array $datosAnteriores = null,
        ?array $datosNuevos = null
    ): void {
        AuditLog::create([
            'user_id'          => Auth::id(),
            'accion'           => $accion,
            'modulo'           => $modulo,
            'entidad_tipo'     => $entidadTipo,
            'entidad_id'       => $entidadId,
            'datos_anteriores' => $datosAnteriores,
            'datos_nuevos'     => $datosNuevos,
            'ip_address'       => Request::ip(),
            'user_agent'       => Request::userAgent(),
            'realizado_en'     => now(),
        ]);
    }
}