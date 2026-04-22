<?php

namespace App\Http\Controllers;

use App\Models\GrupoTrabajo;
use App\Models\Municipio;
use Illuminate\Http\Request;

class GrupoTrabajoController extends Controller
{
    public function index()
    {
        $gruposTrabajo = GrupoTrabajo::with(['municipio', 'consejeria'])->get();
        return view('grupos-trabajo.index', compact('gruposTrabajo'));
    }

    public function show(GrupoTrabajo $grupoTrabajo)
    {
        $grupoTrabajo->load(['municipio', 'consejeria', 'paquetes.mrv', 'actasMrv']);
        return view('grupos-trabajo.show', compact('grupoTrabajo'));
    }

    public function escrutinio(GrupoTrabajo $grupoTrabajo)
    {
        $grupoTrabajo->load(['municipio', 'paquetes.mrv', 'actasMrv']);
        return view('grupos-trabajo.escrutinio', compact('grupoTrabajo'));
    }

    public function cerrar(GrupoTrabajo $grupoTrabajo)
    {
        $grupoTrabajo->update(['estado' => 'cerrado', 'hora_cierre' => now()]);
        return back()->with('success', 'Grupo de trabajo cerrado correctamente.');
    }
}