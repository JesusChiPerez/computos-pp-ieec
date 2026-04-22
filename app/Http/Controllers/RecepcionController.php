<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Municipio;
use App\Models\Mrv;
use App\Models\ReciboPaquete;
use App\Models\MovimientoBodega;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecepcionController extends Controller
{
    public function index()
    {
        $paquetes = Paquete::with(['municipio', 'mrv', 'recibo'])
            ->orderByDesc('hora_recepcion')
            ->paginate(20);

        $municipios = Municipio::where('activo', true)->get();

        return view('recepcion.index', compact('paquetes', 'municipios'));
    }

    public function create()
    {
        $municipios = Municipio::where('activo', true)->get();
        $mrvs       = Mrv::with('municipio')->get();
        return view('recepcion.create', compact('municipios', 'mrvs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'municipio_id'    => 'required|exists:municipios,id',
            'mrv_id'          => 'required|exists:mrvs,id',
            'numero_paquete'  => 'required|integer|min:1',
            'estado_paquete'  => 'required|in:bueno,con_alteracion,danado',
            'observaciones'   => 'nullable|string|max:500',
        ]);

        $conAlteracion = $request->estado_paquete !== 'bueno';

        $paquete = Paquete::create([
            'municipio_id'             => $request->municipio_id,
            'mrv_id'                   => $request->mrv_id,
            'numero_paquete'           => $request->numero_paquete,
            'estado'                   => 'recibido',
            'con_alteracion'           => $conAlteracion,
            'observaciones_recepcion'  => $request->observaciones,
            'hora_recepcion'           => now(),
            'recibido_por_user_id'     => Auth::id(),
        ]);

        ReciboPaquete::create([
            'paquete_id'            => $paquete->id,
            'grupo_trabajo_id'      => $request->grupo_trabajo_id ?? 1,
            'generado_por_user_id'  => Auth::id(),
            'estado_paquete'        => $request->estado_paquete,
            'observaciones'         => $request->observaciones,
            'hora_traslado_bodega'  => now(),
            'copia_entregada_acopio'=> false,
        ]);

        AuditService::registrar(
            'recepcion_paquete',
            'recepcion',
            'Paquete',
            $paquete->id,
            null,
            $paquete->toArray()
        );

        return redirect()->route('recepcion.index')
            ->with('success', 'Paquete registrado correctamente.');
    }

    public function show(Paquete $paquete)
    {
        $paquete->load(['municipio', 'mrv', 'recibo', 'movimientosBodega', 'actaMrv', 'recuentos']);
        return view('recepcion.show', compact('paquete'));
    }

    public function marcarAlteracion(Request $request, Paquete $paquete)
    {
        $anterior = $paquete->toArray();
        $paquete->update(['con_alteracion' => true]);

        AuditService::registrar(
            'marcar_alteracion',
            'recepcion',
            'Paquete',
            $paquete->id,
            $anterior,
            $paquete->fresh()->toArray()
        );

        return back()->with('success', 'Paquete marcado con alteración.');
    }
}