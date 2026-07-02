@extends('layouts.app')

@section('title', 'Detalle: Usuario')

@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Detalle de Usuario</h1>

    <div class="bg-white p-6 rounded-lg shadow space-y-4">
        <div>
            <span class="block text-xs uppercase text-gray-400 font-semibold">Nombre</span>
            <span class="text-gray-800 text-base">{{ $user->name }} {{ $user->lastname }}</span>
        </div>
        <div>
            <span class="block text-xs uppercase text-gray-400 font-semibold">Correo electrónico</span>
            <span class="text-gray-800 text-base">{{ $user->email }}</span>
        </div>
        <div>
            <span class="block text-xs uppercase text-gray-400 font-semibold">Rol</span>
            @if ($user->rol === 'admin')
                <span class="px-2 py-1 text-xs font-semibold text-white bg-red-700 rounded-full">Admin</span>
            @else
                <span class="px-2 py-1 text-xs font-semibold text-white bg-gray-500 rounded-full">Estudiante</span>
            @endif
        </div>
    </div>

    <div class="flex gap-3 mt-6">
        <a href="{{ route('admin.users.edit', $user) }}" class="px-4 py-2 text-white font-semibold bg-yellow-600 rounded-lg shadow hover:bg-yellow-700 transition">
            Editar
        </a>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-gray-700 font-semibold bg-gray-200 rounded-lg hover:bg-gray-300 transition">
            Volver
        </a>
    </div>
</div>
@endsection