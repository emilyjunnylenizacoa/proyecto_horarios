
@php

$classroomPercent = $classroomsTotal > 0
    ? round(($classroomsConClases / $classroomsTotal) * 100)
    : 0;

$teacherPercent = $teachersTotal > 0
    ? round(($teachersConClases / $teachersTotal) * 100)
    : 0;

@endphp


<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

    <!-- Estado de aulas -->

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

        <div class="flex items-center justify-between mb-5">

            <div>

                <h3 class="text-xl font-bold text-slate-800">
                    Estado de Aulas
                </h3>

                <p class="text-sm text-slate-500">
                    Ocupación actual
                </p>

            </div>

            <div class="text-4xl">
                🏫
            </div>

        </div>

        <div class="space-y-4">

            <div class="flex justify-between">
                <span>Total</span>
                <span class="font-bold">{{ $classroomsTotal }}</span>
            </div>

            <div class="flex justify-between">
                <span>Con clases</span>
                <span class="font-bold text-emerald-600">
                    {{ $classroomsConClases }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Libres</span>
                <span class="font-bold text-blue-600">
                    {{ $classroomsLibres }}
                </span>
            </div>

            <div class="mt-5">

                <div class="flex justify-between text-sm text-slate-500 mb-2">

                    <span>Ocupación</span>

                    <span>{{ $classroomPercent }}%</span>

                </div>

                <div class="w-full bg-slate-200 rounded-full h-3">

                    <div
                        class="bg-blue-600 h-3 rounded-full transition-all duration-700"
                        style="width: {{ $classroomPercent }}%">
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Estado docentes -->

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

        <div class="flex items-center justify-between mb-5">

            <div>
                <h3 class="text-xl font-bold text-slate-800">
                    Estado de Docentes
                </h3>

                <p class="text-sm text-slate-500">
                    Distribución de carga
                </p>

            </div>

            <div class="text-4xl">
                👨‍🏫
                
            </div>

        </div>

        <div class="space-y-4">
            

            <div class="flex justify-between">
                <span>Total</span>
                <span class="font-bold">{{ $teachersTotal }}</span>
            </div>

            <div class="flex justify-between">
                <span>Con clases</span>
                <span class="font-bold text-emerald-600">
                    {{ $teachersConClases }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Sin clases</span>
                <span class="font-bold text-orange-500">
                    {{ $teachersSinClases }}
                </span>
            </div>

            <div class="mt-5">

                <div class="flex justify-between text-sm text-slate-500 mb-2">

                    <span>Carga docente</span>

                    <span>{{ $teacherPercent }}%</span>

                </div>

                <div class="w-full bg-slate-200 rounded-full h-3">

                    <div
                        class="bg-emerald-600 h-3 rounded-full transition-all duration-700"
                        style="width: {{ $teacherPercent }}%">
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>