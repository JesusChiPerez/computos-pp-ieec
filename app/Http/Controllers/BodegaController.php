<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\MovimientoBodega;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BodegaController extends Controller
{
    public function index()
    {
        return view('bodega.index');
    }

    public function registrarEntrada(Paquete $paquete)
    {
        $paquete->update(['estado' => 'en_bodega', 'hora_entrada_bodega' => now()]);
        MovimientoBodega::create([
            'paquete_id'             => $paquete->id,
            'registrado_por_user_id' => Auth::id(),
            'tipo_movimiento'        => 'entrada',
            'hora_movimiento'        => now(),
        ]);
        return back()->with('success', 'Entrada a bodega registrada.');
    }

    public function registrarSalidaGt(Request $request, Paquete $paquete)
    {
        $paquete->update(['estado' => 'asignado_gt', 'hora_salida_bodega' => now()]);
        MovimientoBodega::create([
            'paquete_id'             => $paquete->id,
            'registrado_por_user_id' => Auth::id(),
            'tipo_movimiento'        => 'salida_gt',
            'grupo_trabajo_id'       => $request->grupo_trabajo_id,
            'hora_movimiento'        => now(),
        ]);
        return back()->with('success', 'Salida a GT registrada.');
    }

    public function registrarRetorno(Paquete $paquete)
    {
        $paquete->update(['estado' => 'devuelto_bodega', 'hora_devolucion_bodega' => now()]);
        MovimientoBodega::create([
            'paquete_id'             => $paquete->id,
            'registrado_por_user_id' => Auth::id(),
            'tipo_movimiento'        => 'retorno_gt',
            'hora_movimiento'        => now(),
        ]);
        return back()->with('success', 'Retorno a bodega registrado.');
    }
}