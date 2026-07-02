<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

    <div class="flex items-center justify-between">

        <div>

            <h2 class="text-2xl font-bold text-slate-800">
                👋 Bienvenido
            </h2>

            <p class="text-slate-500 mt-1">
                Información de tu sesión actual.
            </p>

        </div>

        <div class="text-5xl">
            👤
        </div>

    </div>

    <div class="grid md:grid-cols-2 gap-6 mt-8">

        <div>

            <p class="text-sm text-slate-500">
                Usuario
            </p>

            <p class="font-semibold text-lg">
                {{ Auth::user()->name }}
                {{ Auth::user()->lastname ?? '' }}
            </p>

        </div>

        <div>

            <p class="text-sm text-slate-500">
                Correo electrónico
            </p>

            <p class="font-semibold">
                {{ Auth::user()->email }}
            </p>

        </div>

        <div>

            <p class="text-sm text-slate-500">
                Rol
            </p>

            <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">

                {{ ucfirst(Auth::user()->rol ?? 'Usuario') }}

            </span>

        </div>

        <div>

            <p class="text-sm text-slate-500">
                Fecha actual
            </p>

            <p class="font-semibold">

                {{ now()->translatedFormat('l, d \d\e F \d\e Y') }}

            </p>

        </div>

    </div>

</div>