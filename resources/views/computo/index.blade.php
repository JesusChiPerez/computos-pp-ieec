@extends('layouts.app')

@section('title', 'Cómputo Municipal')
@section('subtitle', 'Fase 4 — Suma total de resultados por municipio')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @foreach($municipios ?? [] as $municipio)
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex justify-between items-start mb-3">
            <div>
                <div class="font-semibold text-gray-800">{{ $municipio->nombre }}</div>
                <div class="text-xs text-gray-400">{{ $municipio->clave }}</div>
            </div>
            <span class="text-xs px-2 py-1 rounded-full
                @if($municipio->computoMunicipal?->estado === 'cerrado') bg-green-100 text-green-700
                @elseif($municipio->computoMunicipal?->estado === 'verificado') bg-blue-100 text-blue-700
                @elseif($municipio->computoMunicipal?->estado === 'en_verificacion') bg-yellow-100 text-yellow-700
                @else bg-gray-100 text-gray-500
                @endif">
                {{ $municipio->computoMunicipal?->estado ?? 'Pendiente' }}
            </span>
        </div>
        <a href="{{ route('computo.show', $municipio) }}"
           class="block w-full text-center bg-gray-50 hover:bg-blue-50 hover:text-blue-600 text-gray-600 text-sm font-medium py-2 rounded-lg transition-colors mt-3">
            Ver cómputo →
        </a>
    </div>
    @endforeach
</div>

@endsection