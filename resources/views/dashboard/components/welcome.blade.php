<div class="bg-gradient-to-r from-slate-800 via-slate-700 to-blue-700 rounded-3xl shadow-xl p-8 text-white">

    <div class="flex flex-col lg:flex-row justify-between lg:items-center gap-6">

        <div>

            <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-sm font-semibold">
                Panel Principal
            </span>

            <h1 class="mt-4 text-4xl font-extrabold">
                Sistema de Gestión de Horarios Académicos
            </h1>

            <p class="mt-2 text-lg text-slate-200">
                Carrera de Ingeniería Informática
            </p>

            <p class="mt-5 max-w-2xl text-slate-300 leading-relaxed">
                Bienvenido al panel principal del sistema.
                Desde aquí podrás visualizar información general,
                consultar indicadores y acceder rápidamente
                a los diferentes módulos del sistema.
            </p>

        </div>

        <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-6 py-5">

            <p class="text-sm uppercase tracking-wide text-slate-300">
                Fecha actual
            </p>

            <h2 class="mt-2 text-2xl font-bold">
                {{ now()->translatedFormat('l') }}
            </h2>

            <p class="text-slate-200">
                {{ now()->translatedFormat('d \\d\\e F \\d\\e Y') }}
            </p>

        </div>

    </div>

</div>