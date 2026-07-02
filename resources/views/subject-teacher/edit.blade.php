@extends('layouts.app')

@section('title', 'Editar: Asignación Materia-Profesor')

@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Editar Asignación</h1>

    <form method="POST" action="{{ route('subject-teacher.update', [$subject, $teacher]) }}" class="bg-white p-6 rounded-lg shadow">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-1">Materia</label>
            <select name="subject_id" id="subject_id" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-700">
                <option value="">Seleccione una materia</option>
                @foreach ($subjects as $sub)
                    <option value="{{ $sub->id }}" {{ old('subject_id', $subject->id) == $sub->id ? 'selected' : '' }}>
                        {{ $sub->sigla }} - {{ $sub->nombre }}
                    </option>
                @endforeach
            </select>
            @error('subject_id')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="teacher_id" class="block text-sm font-medium text-gray-700 mb-1">Profesor</label>
            <select name="teacher_id" id="teacher_id" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-700">
                <option value="">Seleccione un profesor</option>
                @foreach ($teachers as $t)
                    <option value="{{ $t->id }}" {{ old('teacher_id', $teacher->id) == $t->id ? 'selected' : '' }}>
                        {{ $t->prefijo_academico }} - {{ $t->nombre_completo }}
                    </option>
                @endforeach
            </select>
            @error('teacher_id')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="px-4 py-2 text-white font-semibold bg-red-700 rounded-lg shadow hover:bg-red-800 transition">
                Actualizar
            </button>
            <a href="{{ route('subject-teacher.index') }}" class="px-4 py-2 text-gray-700 font-semibold bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
