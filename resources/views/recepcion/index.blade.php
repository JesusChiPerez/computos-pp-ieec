@extends('layouts.app')

@section('title', 'Recepción de Paquetes')
@section('subtitle', 'Fase 1 — Registro de paquetes consultivos')

@section('content')

<div class="flex justify-between items-center mb-6">
    @role('administrador|consejeria_gt|auxiliar_captura')
    <a href="{{ route('recepcion.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        + Registrar paquete
    </a>
    @endrole
</div>

{{-- Filtros --}}
<div class="bg-white rounded-xl border border-gray-200 p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Municipio</label>
            <select name="municipio_id" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
                <option value="">Todos</option>
                @foreach($municipios as $municipio)
                    <option value="{{ $municipio->id }}" {{ request('municipio_id') == $municipio->id ? 'selected' : '' }}>
                        {{ $municipio->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Estado</label>
            <select name="estado" class="text-sm border border-gray-200 rounded-lg px-3 py-2">
                <option value="">Todos</option>
                <option value="recibido" {{ request('estado') === 'recibido' ? 'selected' : '' }}>Recibido</option>
                <option value="en_bodega" {{ request('estado') === 'en_bodega' ? 'selected' : '' }}>En bodega</option>
                <option value="asignado_gt" {{ request('estado') === 'asignado_gt' ? 'selected' : '' }}>Asignado GT</option>
                <option value="computado" {{ request('estado') === 'computado' ? 'selected' : '' }}>Computado</option>
            </select>
        </div>
        <button type="submit" class="bg-gray-800 text-white text-sm px-4 py-2 rounded-lg">Filtrar</button>
        <a href="{{ route('recepcion.index') }}" class="text-sm text-gray-500 hover:text-gray-700 py-2">Limpiar</a>
    </form>
</div>

{{-- Tabla de paquetes --}}
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">#</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Municipio</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">MRV</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Paquete</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Estado</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Alteración</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Hora recepción</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($paquetes as $paquete)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 text-gray-400">{{ $paquete->id }}</td>
                <td class="px-4 py-3 font-medium text-gray-800">{{ $paquete->municipio->nombre ?? '—' }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $paquete->mrv->clave ?? '—' }}</td>
                <td class="px-4 py-3 text-gray-600"># {{ $paquete->numero_paquete }}</td>
                <td class="px-4 py-3">
                    <span class="text-xs px-2 py-1 rounded-full font-medium
                        @if($paquete->estado === 'computado') bg-green-100 text-green-700
                        @elseif($paquete->estado === 'en_escrutinio') bg-yellow-100 text-yellow-700
                        @elseif($paquete->estado === 'en_bodega') bg-blue-100 text-blue-700
                        @elseif($paquete->estado === 'recibido') bg-gray-100 text-gray-600
                        @else bg-orange-100 text-orange-700
                        @endif">
                        {{ str_replace('_', ' ', ucfirst($paquete->estado)) }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    @if($paquete->con_alteracion)
                        <span class="text-xs px-2 py-1 rounded-full bg-red-100 text-red-700 font-medium">Con alteración</span>
                    @else
                        <span class="text-xs text-gray-400">—</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-gray-500 text-xs">
                    {{ $paquete->hora_recepcion ? $paquete->hora_recepcion->format('d/m/Y H:i') : '—' }}
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('recepcion.show', $paquete) }}"
                       class="text-blue-600 hover:text-blue-800 text-xs font-medium">Ver</a>
                    @if(!$paquete->con_alteracion)
                    @role('administrador|consejeria_gt')
                    <form method="POST" action="{{ route('recepcion.alteracion', $paquete) }}" class="inline ml-2">
                        @csrf @method('PATCH')
                        <button type="submit" class="text-red-500 hover:text-red-700 text-xs"
                            onclick="return confirm('¿Marcar este paquete con alteración?')">
                            Marcar alteración
                        </button>
                    </form>
                    @endrole
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-4 py-8 text-center text-gray-400 text-sm">
                    No hay paquetes registrados aún.
                    <a href="{{ route('recepcion.create') }}" class="text-blue-600 hover:underline ml-1">Registrar el primero</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Paginación --}}
    @if($paquetes->hasPages())
    <div class="px-4 py-3 border-t border-gray-100">
        {{ $paquetes->links() }}
    </div>
    @endif
</div>

@endsection