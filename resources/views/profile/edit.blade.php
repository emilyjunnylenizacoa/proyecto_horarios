@extends('layouts.app')

@section('title', 'Editar Perfil')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4 sm:px-6">

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Editar Perfil</h1>
        <p class="text-slate-500 mt-1">Actualiza tus datos personales y tu contraseña.</p>
    </div>

    {{-- Datos personales --}}
    <div class="bg-white rounded-3xl shadow-lg shadow-slate-100 border border-gray-100 p-8 mb-6">
        <h2 class="text-lg font-bold text-gray-900 mb-1">Datos personales</h2>
        <p class="text-sm text-slate-400 mb-6">Tu nombre y correo se usan para identificarte en el sistema.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                           class="w-full border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-700">
                    @error('name')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="lastname" class="block text-sm font-medium text-gray-700 mb-1">Apellido</label>
                    <input type="text" name="lastname" id="lastname" value="{{ old('lastname', $user->lastname) }}"
                           class="w-full border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-700">
                    @error('lastname')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                       class="w-full border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-700">
                @error('email')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 text-white font-semibold bg-gray-900 rounded-xl shadow hover:bg-gray-800 transition">
                    Guardar Cambios
                </button>
                <a href="{{ route('profile.index') }}" class="px-5 py-2.5 text-gray-700 font-semibold bg-gray-100 rounded-xl hover:bg-gray-200 transition">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

    {{-- Cambiar contraseña --}}
    <div id="password" class="bg-white rounded-3xl shadow-lg shadow-slate-100 border border-gray-100 p-8">
        <h2 class="text-lg font-bold text-gray-900 mb-1">Cambiar contraseña</h2>
        <p class="text-sm text-slate-400 mb-6">Usa una contraseña segura que no compartas con nadie más.</p>

        <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña actual</label>
                <input type="password" name="current_password" id="current_password"
                       class="w-full border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-700">
                @error('current_password')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="password_new" class="block text-sm font-medium text-gray-700 mb-1">Nueva contraseña</label>
                    <input type="password" name="password" id="password_new"
                           class="w-full border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-700">
                    @error('password')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="w-full border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-700">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="px-5 py-2.5 text-white font-semibold bg-red-700 rounded-xl shadow hover:bg-red-800 transition">
                    Actualizar Contraseña
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
