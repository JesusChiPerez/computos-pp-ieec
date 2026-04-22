@extends('layouts.app')

@section('title', 'Control de Bodega')
@section('subtitle', 'Fase 2 — Registro de entrada y salida de paquetes')

@section('content')

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <p class="text-sm text-gray-500">Registra los movimientos de entrada y salida de paquetes en bodega.</p>
    </div>
    <div class="p-6 text-center text-gray-400 text-sm py-12">
        Selecciona un paquete desde
        <a href="{{ route('recepcion.index') }}" class="text-blue-600 hover:underline">Recepción de Paquetes</a>
        para registrar su movimiento en bodega.
    </div>
</div>

@endsection