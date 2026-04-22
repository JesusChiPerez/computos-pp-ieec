<?php

namespace App\Http\Controllers;

use App\Models\Municipio;
use App\Models\Paquete;
use App\Models\GrupoTrabajo;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $municipios = Municipio::where('activo', true)
            ->with(['paquetes', 'computoMunicipal', 'gruposTrabajo'])
            ->get()
            ->map(function ($municipio) {
                $paquetes = $municipio->paquetes;
                $municipio->total_recibidos   = $paquetes->whereIn('estado', ['recibido', 'en_bodega', 'asignado_gt', 'en_escrutinio', 'devuelto_bodega', 'computado'])->count();
                $municipio->total_en_bodega   = $paquetes->where('estado', 'en_bodega')->count();
                $municipio->total_en_gt       = $paquetes->whereIn('estado', ['asignado_gt', 'en_escrutinio'])->count();
                $municipio->total_computados  = $paquetes->where('estado', 'computado')->count();
                $municipio->total_alteracion  = $paquetes->where('con_alteracion', true)->count();
                $municipio->porcentaje_avance = $municipio->total_paquetes_esperados > 0
                    ? round(($municipio->total_computados / $municipio->total_paquetes_esperados) * 100)
                    : 0;
                return $municipio;
            });

        $alertas = Paquete::where('con_alteracion', true)
            ->whereNotIn('estado', ['computado'])
            ->with(['mrv', 'municipio'])
            ->get();

        $gruposActivos = GrupoTrabajo::whereIn('estado', ['recepcion', 'escrutinio'])
            ->with(['municipio', 'consejeria'])
            ->get();

        $ultimasAcciones = AuditLog::with('usuario')
            ->orderByDesc('realizado_en')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'municipios',
            'alertas',
            'gruposActivos',
            'ultimasAcciones'
        ));
    }
}