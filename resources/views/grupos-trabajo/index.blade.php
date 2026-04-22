@extends('layouts.app')

@section('title', 'Grupos de Trabajo')
@section('subtitle', 'Fase 3 — Escrutinio y cómputo en grupos de trabajo')

@section('content')

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Grupo</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Municipio asignado</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Consejería</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Estado</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Hora inicio</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($gruposTrabajo ?? [] as $gt)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium text-gray-800">{{ $gt->nombre }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $gt->municipio->nombre ?? '—' }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $gt->consejeria->name ?? '—' }}</td>
                <td class="px-4 py-3">
                    <span class="text-xs px-2 py-1 rounded-full font-medium
                        @if($gt->estado === 'cerrado') bg-green-100 text-green-700
                        @elseif($gt->estado === 'escrutinio') bg-yellow-100 text-yellow-700
                        @elseif($gt->estado === 'recepcion') bg-blue-100 text-blue-700
                        @else bg-gray-100 text-gray-500
                        @endif">
                        {{ ucfirst($gt->estado) }}
                    </span>
                </td>
                <td class="px-4 py-3 text-gray-500 text-xs">{{ $gt->hora_inicio?->format('d/m/Y H:i') ?? '—' }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('gt.show', $gt) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium">Ver</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-400 text-sm">
                    No hay grupos de trabajo configurados. Configúralos desde Administración.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection