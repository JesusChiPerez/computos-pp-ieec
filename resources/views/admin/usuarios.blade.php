@extends('layouts.app')

@section('title', 'Gestión de Usuarios')
@section('subtitle', 'Administración — Roles y accesos del sistema')

@section('content')

<div class="flex justify-between items-center mb-6">
    <a href="{{ route('admin.usuarios.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
        + Nuevo usuario
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Nombre</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Correo</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Rol</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Registro</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($usuarios ?? [] as $usuario)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium text-gray-800">{{ $usuario->name }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $usuario->email }}</td>
                <td class="px-4 py-3">
                    <span class="text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-700 font-medium">
                        {{ $usuario->getRoleNames()->first() ?? 'Sin rol' }}
                    </span>
                </td>
                <td class="px-4 py-3 text-gray-500 text-xs">{{ $usuario->created_at->format('d/m/Y') }}</td>
                <td class="px-4 py-3 flex gap-3">
                    <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium">Editar</a>
                    <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700 text-xs"
                            onclick="return confirm('¿Eliminar este usuario?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-400 text-sm">No hay usuarios registrados.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection