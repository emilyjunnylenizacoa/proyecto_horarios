@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Usuarios</h1>
        <a href="{{ route('admin.users.create') }}" class="px-4 py-2 text-white font-semibold bg-red-700 rounded-lg shadow hover:bg-red-800 transition">
            + Nuevo
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full text-sm text-left">
            <thead class="text-white bg-red-800">
                <tr>
                    <th class="px-4 py-3">Nombre</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Rol</th>
                    <th class="px-4 py-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($users as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $item->name }} {{ $item->lastname }}</td>
                        <td class="px-4 py-3">{{ $item->email }}</td>
                        <td class="px-4 py-3">
                            @if ($item->rol === 'admin')
                                <span class="px-2 py-1 text-xs font-semibold text-white bg-red-700 rounded-full">Admin</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold text-white bg-gray-500 rounded-full">Estudiante</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('admin.users.show', $item) }}" class="px-3 py-1 text-xs text-white bg-blue-600 rounded hover:bg-blue-700">Ver</a>
                            <a href="{{ route('admin.users.edit', $item) }}" class="px-3 py-1 text-xs text-white bg-yellow-600 rounded hover:bg-yellow-700">Editar</a>
                            @if ($item->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('¿Eliminar este usuario?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 text-xs text-white bg-red-600 rounded hover:bg-red-700">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">No hay registros de usuarios.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection