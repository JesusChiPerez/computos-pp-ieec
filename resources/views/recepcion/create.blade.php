@extends('layouts.app')

@section('title', 'Registrar Paquete')
@section('subtitle', 'Fase 1 — Nuevo paquete consultivo')

@section('content')

<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200 p-6">

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <ul class="text-sm text-red-700 space-y-1">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('recepcion.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Municipio</label>
                <select name="municipio_id" required
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Selecciona un municipio</option>
                    @foreach($municipios as $municipio)
                        <option value="{{ $municipio->id }}" {{ old('municipio_id') == $municipio->id ? 'selected' : '' }}>
                            {{ $municipio->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mesa Receptora de Voto (MRV)</label>
                <select name="mrv_id" required
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Selecciona una MRV</option>
                    @foreach($mrvs as $mrv)
                        <option value="{{ $mrv->id }}" {{ old('mrv_id') == $mrv->id ? 'selected' : '' }}>
                            {{ $mrv->clave }} — {{ $mrv->municipio->nombre ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Número de paquete</label>
                <input type="number" name="numero_paquete" min="1" value="{{ old('numero_paquete', 1) }}" required
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Estado del paquete</label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach(['bueno' => ['Bueno', 'green'], 'con_alteracion' => ['Con alteración', 'yellow'], 'danado' => ['Dañado', 'red']] as $valor => $datos)
                    <label class="cursor-pointer">
                        <input type="radio" name="estado_paquete" value="{{ $valor }}"
                            {{ old('estado_paquete', 'bueno') === $valor ? 'checked' : '' }}
                            class="sr-only peer">
                        <div class="border-2 rounded-lg p-3 text-center text-sm font-medium transition-all
                            peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700
                            border-gray-200 text-gray-600 hover:border-gray-300">
                            {{ $datos[0] }}
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
                <textarea name="observaciones" rows="3" maxlength="500"
                    placeholder="Descripción del estado físico del paquete, sellos, etiquetas, etc."
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('observaciones') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-2 rounded-lg transition-colors">
                    Registrar paquete
                </button>
                <a href="{{ route('recepcion.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-6 py-2 rounded-lg transition-colors">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

@endsection