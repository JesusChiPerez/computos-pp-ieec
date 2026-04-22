<?php

namespace App\Http\Controllers;

use App\Models\Constancia;
use App\Models\Municipio;
use Illuminate\Http\Request;

class ConstanciaController extends Controller
{
    public function index()
    {
        $constancias = Constancia::with(['municipio'])->get();
        return view('constancias.index', compact('constancias'));
    }

    public function generar(Municipio $municipio)
    {
        return back()->with('success', 'Constancia generada.');
    }

    public function pdf(Constancia $constancia)
    {
        return back()->with('info', 'PDF en construcción.');
    }

    public function remitir(Constancia $constancia)
    {
        return back()->with('success', 'Constancia remitida.');
    }
}