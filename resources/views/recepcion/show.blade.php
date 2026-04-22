@extends('layouts.app')

@section('title', 'Detalle de Paquete')
@section('subtitle', 'Paquete #{{ $paquete->numero_paquete }} — {{ $paquete->municipio->nombre ?? "" }}')

@section('content')

<div class="max-w-3xl space-y-6">

    {{-- Info general --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Información del paquete</h3>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-gray-500">Municipio:</span> <span class="font-medium">{{ $paquete->municipio->nombre ?? '—' }}</span></div>
            <div><span class="text-gray-500">MRV:</span> <span class="font-medium">{{ $paquete->mrv->clave ?? '—' }}</span></div>
            <div><span class="text-gray-500">Número de paquete:</span> <span class="font-medium">#{{ $paquete->numero_paquete }}</span></div>
            <div><span class="text-gray-500">Estado actual:</span>
                <span class="font-medium">{{ str_replace('_', ' ', ucfirst($paquete->estado)) }}</span>
            </div>
            <div><span class="text-gray-500">Con alteración:</span>
                <span class="{{ $paquete->con_alteracion ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
                    {{ $paquete->con_alteracion ? 'Sí' : 'No' }}
                </span>
            </div>
            <div><span class="text-gray-500">Hora recepción:</span>
                <span class="font-medium">{{ $paquete->hora_recepcion?->format('d/m/Y H:i') ?? '—' }}</span>
            </div>
        </div>
        @if($paquete->observaciones_recepcion)
        <div class="mt-4 p-3 bg-gray-50 rounded-lg">
            <span class="text-xs text-gray-500">Observaciones:</span>
            <p class="text-sm text-gray-700 mt-1">{{ $paquete->observaciones_recepcion }}</p>
        </div>
        @endif
    </div>

    {{-- Timeline de movimientos --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Historial de movimientos en bodega</h3>
        @if($paquete->movimientosBodega->count() > 0)
        <div class="space-y-3">
            @foreach($paquete->movimientosBodega as $mov)
            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                <div class="w-2 h-2 rounded-full bg-blue-500 mt-1.5 flex-shrink-0"></div>
                <div>
                    <div class="text-sm font-medium text-gray-700">{{ str_replace('_', ' ', ucfirst($mov->tipo_movimiento)) }}</div>
                    <div class="text-xs text-gray-400">{{ $mov->hora_movimiento?->format('d/m/Y H:i') }}</div>
                    @if($mov->observaciones)
                    <div class="text-xs text-gray-500 mt-1">{{ $mov->observaciones }}</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
            <p class="text-sm text-gray-400">Sin movimientos registrados.</p>
        @endif
    </div>

    <a href="{{ route('recepcion.index') }}"
       class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">
        ← Volver a recepción
    </a>
</div>

@endsection