@php

$cards = [

    [
        'title' => 'Especialidades',
        'value' => $counters['specialties'],
        'icon' => '🎓',
        'color' => 'bg-blue-600',
        'description' => 'Especialidades registradas',
    ],

    [
        'title' => 'Semestres',
        'value' => $counters['semesters'],
        'icon' => '📅',
        'color' => 'bg-amber-500',
        'description' => 'Semestres disponibles',
    ],

    [
        'title' => 'Docentes',
        'value' => $counters['teachers'],
        'icon' => '👨‍🏫',
        'color' => 'bg-emerald-600',
        'description' => 'Docentes registrados',
    ],

    [
        'title' => 'Materias',
        'value' => $counters['subjects'],
        'icon' => '📚',
        'color' => 'bg-purple-600',
        'description' => 'Materias registradas',
    ],

    [
        'title' => 'Aulas',
        'value' => $counters['classrooms'],
        'icon' => '🏫',
        'color' => 'bg-rose-600',
        'description' => 'Aulas disponibles',
    ],

    [
        'title' => 'Bloques Horarios',
        'value' => $counters['time_slots'],
        'icon' => '🕒',
        'color' => 'bg-cyan-600',
        'description' => 'Bloques configurados',
    ],

    [
        'title' => 'Grupos',
        'value' => $counters['groups'],
        'icon' => '👥',
        'color' => 'bg-orange-500',
        'description' => 'Grupos creados',
    ],

    [
        'title' => 'Clases Programadas',
        'value' => $counters['available_classes'],
        'icon' => '💻',
        'color' => 'bg-red-600',
        'description' => 'Clases disponibles',
    ],

];

@endphp

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

    @foreach($cards as $card)

        @include('dashboard.components.stat-card', $card)

    @endforeach

</div>