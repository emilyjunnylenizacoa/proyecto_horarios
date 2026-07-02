@php

$totalResources =
    $counters['specialties'] +
    $counters['semesters'] +
    $counters['teachers'] +
    $counters['subjects'] +
    $counters['classrooms'] +
    $counters['time_slots'] +
    $counters['groups'] +
    $counters['available_classes'];

$occupancy = $classroomsTotal > 0
    ? round(($classroomsConClases / $classroomsTotal) * 100)
    : 0;

@endphp

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

    <div class="flex justify-between items-center mb-6">

        <div>

            <h2 class="text-2xl font-bold text-slate-800">
                Resumen Ejecutivo
            </h2>

            <p class="text-slate-500">
                Información consolidada del sistema.
            </p>

        </div>

        <div class="text-5xl">

            📈

        </div>

    </div>

    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

        <div>

            <p class="text-sm text-slate-500">
                Recursos registrados
            </p>

            <p class="text-3xl font-bold text-slate-800 mt-2">
                {{ $totalResources }}
            </p>

        </div>

        <div>

            <p class="text-sm text-slate-500">
                Ocupación de aulas
            </p>

            <p class="text-3xl font-bold text-blue-600 mt-2">
                {{ $occupancy }}%
            </p>

        </div>

        <div>

            <p class="text-sm text-slate-500">
                Estado del sistema
            </p>

            <p class="text-3xl font-bold text-emerald-600 mt-2">
                Operativo
            </p>

        </div>

        <div>

            <p class="text-sm text-slate-500">
                Usuario conectado
            </p>

            <p class="text-xl font-bold text-slate-800 mt-2">
                {{ Auth::user()->name }}
            </p>

        </div>

    </div>

</div>