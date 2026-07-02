<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

    <div class="flex items-center justify-between mb-6">

        <div>

            <h2 class="text-2xl font-bold text-slate-800">
                Estado General
            </h2>

            <p class="text-slate-500">
                Verificación rápida de la configuración del sistema.
            </p>

        </div>

        <div class="text-5xl">
            📊
        </div>

    </div>

    <div class="space-y-4">

        <div class="flex justify-between items-center">

            <span>Especialidades</span>

            @if($counters['specialties'] > 0)
                <span class="text-green-600 font-semibold">✔ Configurado</span>
            @else
                <span class="text-red-500 font-semibold">✖ Pendiente</span>
            @endif

        </div>

        <div class="flex justify-between items-center">

            <span>Semestres</span>

            @if($counters['semesters'] > 0)
                <span class="text-green-600 font-semibold">✔ Configurado</span>
            @else
                <span class="text-red-500 font-semibold">✖ Pendiente</span>
            @endif

        </div>

        <div class="flex justify-between items-center">

            <span>Docentes</span>

            @if($counters['teachers'] > 0)
                <span class="text-green-600 font-semibold">✔ Configurado</span>
            @else
                <span class="text-red-500 font-semibold">✖ Pendiente</span>
            @endif

        </div>

        <div class="flex justify-between items-center">

            <span>Materias</span>

            @if($counters['subjects'] > 0)
                <span class="text-green-600 font-semibold">✔ Configurado</span>
            @else
                <span class="text-red-500 font-semibold">✖ Pendiente</span>
            @endif

        </div>

        <div class="flex justify-between items-center">

            <span>Clases Programadas</span>

            @if($counters['available_classes'] > 0)
                <span class="text-green-600 font-semibold">✔ Disponibles</span>
            @else
                <span class="text-amber-500 font-semibold">Sin programación</span>
            @endif

        </div>

    </div>

</div>