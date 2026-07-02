@extends('layouts.app')

@section('content')
<h1>Detalle de la Materia</h1>

<p><strong>Nombre:</strong> {{ $subject->name }}</p>
<p><strong>Créditos:</strong> {{ $subject->credits }}</p>

<a href="{{ route('subjects.index') }}">⬅ Volver</a>
@endsection
