@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

@include('dashboard.components.welcome')

@include('dashboard.components.user-info')

<section class="mb-10">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Estado del Sistema
        </h2>
        <p class="text-slate-500">
            Información general sobre la utilización de recursos.
        </p>
    </div>
    @include('dashboard.components.system-status')
</section>

<section class="mb-10">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Accesos Rápidos
        </h2>
        <p class="text-slate-500">
            Accede rápidamente a los principales módulos del sistema.
        </p>
    </div>

    @include('dashboard.components.quick-actions')
</section>

<section class="mb-10">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Resumen General
        </h2>
        <p class="text-slate-500">
            Estadísticas principales del sistema académico.
        </p>
    </div>
    @include('dashboard.components.stats-grid')
</section>

<section>
    @include('dashboard.components.system-overview')
</section>
<div id="dashboard-react"></div>
<script>
    window.dashboardData = {!! json_encode([
        'counters' => $counters,
        'teachersTotal' => $teachersTotal,
        'teachersConClases' => $teachersConClases,
        'teachersSinClases' => $teachersSinClases,
        'classroomsTotal' => $classroomsTotal,
        'classroomsConClases' => $classroomsConClases,
        'classroomsLibres' => $classroomsLibres,
    ]) !!};
</script>
@endsection