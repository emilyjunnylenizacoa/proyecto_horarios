@extends('layouts.app')

@section('content')
<h1>Detalle del Aula</h1>

<p><strong>Nombre:</strong> {{ $classroom->name }}</p>
<p><strong>Capacidad:</strong> {{ $classroom->capacity }}</p>

<a href="{{ route('classrooms.index') }}">⬅ Volver</a>
@endsection
