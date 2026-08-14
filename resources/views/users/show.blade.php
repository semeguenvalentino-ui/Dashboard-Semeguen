@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('estudiantes.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-red-600 transition mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Volver al listado
    </a>

    <div class="bg-white border border-[#e3e3e0] rounded-3xl overflow-hidden shadow-sm">
        <div class="h-32 bg-gradient-to-r from-red-50 to-orange-50 border-b border-[#e3e3e0]"></div>

        <div class="px-8 pb-8">
            <div class="relative">
                <div class="absolute -top-16 left-0">
                    @if($estudiante->foto_perfil)
                        <img src="{{ asset('storage/' . $estudiante->foto_perfil) }}" 
                             class="w-32 h-32 rounded-2xl object-cover border-4 border-white shadow-md">
                    @else
                        <div class="w-32 h-32 rounded-2xl bg-red-100 flex items-center justify-center text-red-500 text-4xl font-bold border-4 border-white shadow-md">
                            {{ substr($estudiante->nombre, 0, 1) }}
                        </div>
                    @endif
                </div>

                <div class="flex justify-end pt-4 gap-3">
                    <a href="{{ route('estudiantes.edit', $estudiante) }}" class="px-4 py-2 bg-white border border-gray-300 rounded-full text-sm font-medium hover:bg-gray-50 transition">
                        Editar Perfil
                    </a>
                </div>
            </div>

            <div class="mt-20">
                <h1 class="text-3xl font-bold text-[#1b1b18]">{{ $estudiante->nombre }} {{ $estudiante->apellido }}</h1>
                <p class="text-gray-500">Estudiante Matriculado</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wider text-gray-400">Documento de Identidad (DNI)</label>
                            <p class="text-lg font-mono text-gray-700">{{ $estudiante->dni }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wider text-gray-400">Fecha de Nacimiento</label>
                            <p class="text-lg text-gray-700">{{ \Carbon\Carbon::parse($estudiante->fecha_nacimiento)->format('d \d\e F, Y') }}</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-semibold text-[#1b1b18] mb-2">Estado Académico</h3>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                            <span class="text-sm text-gray-600">Activo / Regular</span>
                        </div>
                        <p class="text-xs text-gray-400 mt-4 italic">Registrado el {{ $estudiante->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection