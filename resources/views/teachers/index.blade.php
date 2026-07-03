@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Listado de Docentes</h1>

    <a href="{{ route('teachers.create') }}" class="btn btn-primary mb-3">Nuevo Docente</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Prefijo Académico</th>
                <th>Nombre Completo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teachers as $teacher)
                <tr>
                    <td>{{ $teacher->id }}</td>
                    <td>{{ $teacher->prefijo_academico }}</td>
                    <td>{{ $teacher->nombre_completo }}</td>
                    <td>
                        <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este docente?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
