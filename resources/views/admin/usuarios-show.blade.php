@extends('layouts.app')

@section('title', 'Detalle de Usuario')
@section('subtitle', 'Administración')

@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4 text-sm">
        <div><span class="text-gray-500">Nombre:</span> <span class="font-medium ml-2">{{ $usuario->name }}</span></div>
        <div><span class="text-gray-500">Correo:</span> <span class="font-medium ml-2">{{ $usuario->email }}</span></div>
        <div><span class="text-gray-500">Rol:</span>
            <span class="ml-2 text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-700 font-medium">
                {{ $usuario->getRoleNames()->first() ?? 'Sin rol' }}
            </span>
        </div>
        <div><span class="text-gray-500">Registro:</span> <span class="font-medium ml-2">{{ $usuario->created_at->format('d/m/Y H:i') }}</span></div>

        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.usuarios.edit', $usuario) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                Editar
            </a>
            <a href="{{ route('admin.usuarios.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">
                ← Volver
            </a>
        </div>
    </div>
</div>
@endsection