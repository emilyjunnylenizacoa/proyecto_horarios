@php

$actions = [

    [
        'title' => 'Materias',
        'icon' => '📚',
        'route' => 'subjects.index',
        'color' => 'bg-purple-500'
    ],

    [
        'title' => 'Docentes',
        'icon' => '👨‍🏫',
        'route' => 'teachers.index',
        'color' => 'bg-emerald-500'
    ],

    [
        'title' => 'Aulas',
        'icon' => '🏫',
        'route' => 'classrooms.index',
        'color' => 'bg-rose-500'
    ],

    [
        'title' => 'Especialidades',
        'icon' => '🎓',
        'route' => 'specialties.index',
        'color' => 'bg-blue-500'
    ],

    [
        'title' => 'Semestres',
        'icon' => '📅',
        'route' => 'semesters.index',
        'color' => 'bg-amber-500'
    ],

    [
        'title' => 'Horarios',
        'icon' => '🗓️',
        'route' => 'available-classes.index',
        'color' => 'bg-cyan-500'
    ],

];

@endphp

<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-5">

@foreach($actions as $action)

    @if(Route::has($action['route']))

        <a href="{{ route($action['route']) }}"
           class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg transition p-5 text-center">

            <div class="text-4xl mb-3">
                {{ $action['icon'] }}
            </div>

            <h3 class="font-bold text-slate-800">
                {{ $action['title'] }}
            </h3>

            <p class="text-sm text-blue-600 mt-2">
                Abrir módulo →
            </p>

        </a>

    @else

        <div class="bg-slate-100 rounded-2xl border border-slate-200 p-5 text-center opacity-70">

            <div class="text-4xl mb-3">
                {{ $action['icon'] }}
            </div>

            <h3 class="font-bold text-slate-600">
                {{ $action['title'] }}
            </h3>

            <p class="text-sm text-slate-500 mt-2">
                Próximamente
            </p>

        </div>

    @endif

@endforeach

</div>