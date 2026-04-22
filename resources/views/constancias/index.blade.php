@extends('layouts.app')

@section('title', 'Constancias')
@section('subtitle', 'Fase 4 — Expedición y remisión de constancias de resultado')

@section('content')

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Folio</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Municipio</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Proyecto ganador</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Estado</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Expedición</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($constancias ?? [] as $constancia)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-mono text-xs text-gray-600">{{ $constancia->folio }}</td>
                <td class="px-4 py-3 font-medium text-gray-800">{{ $constancia->municipio->nombre ?? '—' }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $constancia->proyectos_ganadores }}</td>
                <td class="px-4 py-3">
                    <span class="text-xs px-2 py-1 rounded-full
                        @if($constancia->estado === 'remitida') bg-green-100 text-green-700
                        @elseif($constancia->estado === 'firmada') bg-blue-100 text-blue-700
                        @else bg-yellow-100 text-yellow-700
                        @endif">
                        {{ ucfirst($constancia->estado) }}
                    </span>
                </td>
                <td class="px-4 py-3 text-gray-500 text-xs">{{ $constancia->hora_expedicion?->format('d/m/Y H:i') ?? '—' }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('constancias.pdf', $constancia) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium">PDF</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-400 text-sm">No hay constancias generadas aún.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection