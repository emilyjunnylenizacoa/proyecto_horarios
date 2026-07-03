@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Docente</h1>

    <form action="{{ route('teachers.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="prefijo_academico" class="form-label">Prefijo Académico</label>
            <input type="text" name="prefijo_academico" id="prefijo_academico" class="form-control" value="{{ old('prefijo_academico') }}">
            @error('prefijo_academico')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nombre_completo" class="form-label">Nombre Completo</label>
            <input type="text" name="nombre_completo" id="nombre_completo" class="form-control" value="{{ old('nombre_completo') }}">
            @error('nombre_completo')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
