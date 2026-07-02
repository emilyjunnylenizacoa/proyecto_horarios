<div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border border-slate-200 overflow-hidden">

    <div class="h-2 {{ $color }}"></div>

    <div class="p-5">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-sm text-slate-500 font-medium">
                    {{ $title }}
                </p>

                <h2 class="mt-2 text-4xl font-bold text-slate-800">
                    {{ $value }}
                </h2>

            </div>

            <div class="text-4xl">
                {{ $icon }}
            </div>

        </div>

        @isset($description)

            <p class="mt-4 text-sm text-slate-500">
                {{ $description }}
            </p>

        @endisset

        @if(isset($route) && Route::has($route))

            <div class="mt-5">

                <a href="{{ route($route) }}"
                class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800 transition">

                    Ver módulo →

                </a>

            </div>

        @endif
            </div>

</div>