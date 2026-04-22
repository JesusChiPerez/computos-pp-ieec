@extends('layouts.app')

@section('title', 'Dashboard General')
@section('subtitle', 'Monitoreo en tiempo real del proceso de cómputo')

@section('content')

{{-- Alertas activas --}}
@if($alertas->count() > 0)
<div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
    <div class="flex items-center gap-2 mb-2">
        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span class="text-sm font-semibold text-red-700">{{ $alertas->count() }} paquete(s) con muestra de alteración pendiente</span>
    </div>
    <div class="flex flex-wrap gap-2">
        @foreach($alertas as $alerta)
        <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">
            {{ $alerta->municipio->nombre }} — MRV {{ $alerta->mrv->clave ?? 'N/A' }} — Paquete #{{ $alerta->numero_paquete }}
        </span>
        @endforeach
    </div>
</div>
@endif

{{-- Tarjetas por municipio --}}
<div class="mb-6">
    <h2 class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-3">Estado por municipio</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($municipios as $municipio)
        <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">

            {{-- Encabezado municipio --}}
            <div class="flex items-start justify-between mb-3">
                <div>
                    <div class="font-semibold text-gray-800 text-sm">{{ $municipio->nombre }}</div>
                    <div class="text-xs text-gray-400">{{ $municipio->clave }}</div>
                </div>
                <span class="text-xs px-2 py-1 rounded-full font-medium
                    @if($municipio->fase_actual === 'cerrado') bg-green-100 text-green-700
                    @elseif($municipio->fase_actual === 'computo') bg-blue-100 text-blue-700
                    @elseif($municipio->fase_actual === 'escrutinio') bg-yellow-100 text-yellow-700
                    @elseif($municipio->fase_actual === 'recepcion') bg-orange-100 text-orange-700
                    @else bg-gray-100 text-gray-500
                    @endif">
                    {{ ucfirst($municipio->fase_actual) }}
                </span>
            </div>

            {{-- Barra de progreso --}}
            <div class="mb-3">
                <div class="flex justify-between text-xs text-gray-500 mb-1">
                    <span>Avance</span>
                    <span>{{ $municipio->porcentaje_avance }}%</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="h-2 rounded-full transition-all
                        @if($municipio->porcentaje_avance === 100) bg-green-500
                        @elseif($municipio->porcentaje_avance > 50) bg-blue-500
                        @else bg-orange-400
                        @endif"
                        style="width: {{ $municipio->porcentaje_avance }}%">
                    </div>
                </div>
            </div>

            {{-- Contadores --}}
            <div class="grid grid-cols-4 gap-2 text-center">
                <div class="bg-gray-50 rounded-lg p-2">
                    <div class="text-sm font-bold text-gray-700">{{ $municipio->total_recibidos }}</div>
                    <div class="text-xs text-gray-400">Recibidos</div>
                </div>
                <div class="bg-blue-50 rounded-lg p-2">
                    <div class="text-sm font-bold text-blue-600">{{ $municipio->total_en_bodega }}</div>
                    <div class="text-xs text-gray-400">Bodega</div>
                </div>
                <div class="bg-yellow-50 rounded-lg p-2">
                    <div class="text-sm font-bold text-yellow-600">{{ $municipio->total_en_gt }}</div>
                    <div class="text-xs text-gray-400">En GT</div>
                </div>
                <div class="bg-green-50 rounded-lg p-2">
                    <div class="text-sm font-bold text-green-600">{{ $municipio->total_computados }}</div>
                    <div class="text-xs text-gray-400">Listos</div>
                </div>
            </div>

            {{-- Alerta alteración --}}
            @if($municipio->total_alteracion > 0)
            <div class="mt-3 flex items-center gap-1 text-xs text-red-600 bg-red-50 rounded-lg px-2 py-1">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $municipio->total_alteracion }} paquete(s) con alteración
            </div>
            @endif

        </div>
        @endforeach
    </div>
</div>

{{-- Panel inferior: GTs activos + últimas acciones --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Grupos de trabajo activos --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3">Grupos de trabajo activos</h3>
        @if($gruposActivos->count() > 0)
            <div class="space-y-2">
                @foreach($gruposActivos as $gt)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <div class="text-sm font-medium text-gray-700">{{ $gt->nombre }}</div>
                        <div class="text-xs text-gray-400">{{ $gt->municipio->nombre ?? '—' }}</div>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full
                        @if($gt->estado === 'escrutinio') bg-yellow-100 text-yellow-700
                        @else bg-blue-100 text-blue-700
                        @endif">
                        {{ ucfirst($gt->estado) }}
                    </span>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-sm text-gray-400 text-center py-6">No hay grupos de trabajo activos</div>
        @endif
    </div>

    {{-- Últimas acciones --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3">Últimas acciones registradas</h3>
        @if($ultimasAcciones->count() > 0)
            <div class="space-y-2">
                @foreach($ultimasAcciones as $log)
                <div class="flex items-start gap-3 p-2 border-b border-gray-50 last:border-0">
                    <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-xs font-bold text-blue-600">{{ strtoupper(substr($log->usuario->name ?? 'S', 0, 1)) }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-medium text-gray-700">{{ $log->accion }}</div>
                        <div class="text-xs text-gray-400">{{ $log->usuario->name ?? 'Sistema' }} — {{ $log->modulo }}</div>
                    </div>
                    <div class="text-xs text-gray-300 flex-shrink-0">{{ $log->realizado_en->format('H:i') }}</div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-sm text-gray-400 text-center py-6">Sin acciones registradas aún</div>
        @endif
    </div>

</div>

@endsection