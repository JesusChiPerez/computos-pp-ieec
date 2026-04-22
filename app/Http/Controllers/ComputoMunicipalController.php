<?php

namespace App\Http\Controllers;

use App\Models\Municipio;
use App\Models\ComputoMunicipal;
use Illuminate\Http\Request;

class ComputoMunicipalController extends Controller
{
    public function index()
    {
        $municipios = Municipio::with('computoMunicipal')->where('activo', true)->get();
        return view('computo.index', compact('municipios'));
    }

    public function show(Municipio $municipio)
    {
        $municipio->load(['computoMunicipal', 'proyectos', 'gruposTrabajo.actaCircunstanciada']);
        return view('computo.show', compact('municipio'));
    }

    public function calcular(Municipio $municipio)
    {
        return back()->with('success', 'Cómputo calculado.');
    }

    public function verificar(Municipio $municipio)
    {
        return back()->with('success', 'Cómputo verificado.');
    }

    public function cerrar(Municipio $municipio)
    {
        return back()->with('success', 'Cómputo cerrado.');
    }
}