@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-4 sm:px-6">
    
    <div class="relative bg-white rounded-4xl shadow-2xl shadow-red-100 border border-gray-100 overflow-hidden">
        
        <div class="h-32 bg-linear-to-r from-red-900 to-red-600"></div>

        <div class="px-8 pb-8">
            <div class="relative -mt-16 mb-6">
                <div class="w-32 h-32 bg-white rounded-full p-2 shadow-xl shadow-red-200">
                    <div class="w-full h-full bg-red-50 rounded-full flex items-center justify-center text-2xl font-bold text-red-800 uppercase">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ auth()->user()->name }} {{ auth()->user()->lastname }}</h2>
                <p class="text-red-600 font-medium">Perfil de Usuario</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                    <label class="block text-[10px] uppercase font-bold text-gray-400 tracking-widest">Correo Electrónico</label>
                    <p class="text-gray-700 font-medium mt-1">{{ auth()->user()->email }}</p>
                </div>

                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                    <label class="block text-[10px] uppercase font-bold text-gray-400 tracking-widest">Rol del Sistema</label>
                    @if(auth()->user()->rol)
                        <span class="inline-block px-3 py-1 bg-red-100 text-red-700 text-sm font-bold rounded-lg mt-1">
                            {{ auth()->user()->rol }}
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 bg-gray-200 text-gray-600 text-sm font-bold rounded-lg mt-1 italic">
                            Sin asignar
                        </span>
                    @endif
                </div>

                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100 col-span-1 md:col-span-2">
                    <label class="block text-[10px] uppercase font-bold text-gray-400 tracking-widest">Registrado el</label>
                    <p class="text-gray-700 font-medium mt-1">{{ auth()->user()->created_at ? auth()->user()->created_at->format('d/m/Y') : 'N/A' }}</p>
                </div>
            </div>

            <div class="mt-10 flex flex-wrap gap-4">
                <a href="{{ route('schedule.grid') }}" class="flex-1 text-center bg-red-700 hover:bg-red-800 text-white py-4 rounded-2xl font-bold transition-all transform hover:scale-[1.02] shadow-lg shadow-red-200">
                    Ir al Horario
                </a>
                <a href="{{ route('saved-schedules.index') }}" class="flex-1 text-center bg-white border-2 border-red-200 hover:bg-red-50 text-red-700 py-4 rounded-2xl font-bold transition-all transform hover:scale-[1.02]">
                    Mis Horarios
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
