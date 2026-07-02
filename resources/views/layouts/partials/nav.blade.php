<nav id="main-nav" class="hidden md:flex md:items-center w-full md:w-auto mt-3 md:mt-0">
    <ul class="flex flex-col md:flex-row md:space-x-2 text-sm font-medium space-y-1 md:space-y-0">
        @auth
            <li>
                <a href="{{ url('/horario') }}"
                   class="block px-3 py-1.5 rounded-lg transition {{ request()->is('horario*') && !request()->is('horarios*') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">
                    Horario General
                </a>
            </li>
            <li>
                <a href="{{ url('/saved-schedules') }}"
                   class="block px-3 py-1.5 rounded-lg transition {{ request()->is('saved-schedules*') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">
                    Mis Horarios
                </a>
            </li>
            <li>
                <a href="{{ route('subjects.index') }}"
                   class="block px-3 py-1.5 rounded-lg transition {{ request()->routeIs('subjects.*') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">
                    Materias
                </a>
            </li>
            <li>
                <a href="{{ route('profile.index') }}"
                   class="block px-3 py-1.5 rounded-lg transition {{ request()->is('perfil') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">
                    Perfil
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit"
                            class="block w-full text-left px-3 py-1.5 rounded-lg transition hover:bg-white/10">
                        Cerrar Sesión
                    </button>
                </form>
            </li>
        @else
            <li>
                <a href="{{ route('login') }}"
                   class="block px-3 py-1.5 rounded-lg transition {{ request()->is('login') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">
                    Iniciar Sesión
                </a>
            </li>
            <li>
                <a href="{{ route('register') }}"
                   class="block px-3 py-1.5 rounded-lg transition {{ request()->is('register') ? 'bg-white/15 font-semibold' : 'hover:bg-white/10' }}">
                    Registrarse
                </a>
            </li>
        @endauth
    </ul>
</nav>
