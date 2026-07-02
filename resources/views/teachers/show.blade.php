@extends('layouts.app')

@section('title', 'Detalle: Docente')

@section('content')
<div class="p-6 max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Detalle de Docente</h1>

    <div class="bg-white p-6 rounded-lg shadow space-y-4">
        <div>
            <span class="block text-xs uppercase text-gray-400 font-semibold">Prefijo académico</span>
            <span class="text-gray-800 text-base">{{ $teacher->prefijo_academico }}</span>
        </div>
        <div>
            <span class="block text-xs uppercase text-gray-400 font-semibold">Nombre completo</span>
            <span class="text-gray-800 text-base">{{ $teacher->nombre_completo }}</span>
        </div>
        <div>
            <span class="block text-xs uppercase text-gray-400 font-semibold mb-2">Materias a cargo</span>
            @forelse ($teacher->subjects as $subject)
                <span class="inline-block px-2 py-1 mr-1 mb-1 text-xs font-semibold text-white bg-emerald-600 rounded-full">{{ $subject->nombre }}</span>
            @empty
                <p class="text-sm text-gray-400">Este docente no tiene materias asignadas.</p>
            @endforelse
        </div>
    </div>

    <div class="flex gap-3 mt-6">
        <a href="{{ route('teachers.edit', $teacher) }}" class="px-4 py-2 text-white font-semibold bg-yellow-600 rounded-lg shadow hover:bg-yellow-700 transition">
            Editar
        </a>
        <a href="{{ route('teachers.index') }}" class="px-4 py-2 text-gray-700 font-semibold bg-gray-200 rounded-lg hover:bg-gray-300 transition">
            Volver
        </a>
    </div>
</div>
@endsection