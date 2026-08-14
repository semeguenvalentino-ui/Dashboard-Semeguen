@extends('layouts.app')

@section('content')
<h1>Registrar Nuevo Estudiante</h1>
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl border border-[#e3e3e0] shadow-sm animate-in fade-in slide-in-from-bottom-4 duration-700">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-[#1b1b18]">Registrar Nuevo Estudiante</h2>
        <p class="text-gray-500 text-sm mt-1">Completa los campos para dar de alta al alumno en el sistema.</p>
    </div>

    <form action="{{ route('estudiantes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500/20 focus:border-red-500 outline-none transition shadow-sm" 
                    required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Apellido</label>
                <input type="text" name="apellido" value="{{ old('apellido') }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500/20 focus:border-red-500 outline-none transition shadow-sm" 
                    required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">DNI</label>
            <input type="text" name="dni" value="{{ old('dni') }}" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500/20 focus:border-red-500 outline-none transition shadow-sm" 
                required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Nacimiento</label>
            <input type="date" name="fecha_nacimiento" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500/20 focus:border-red-500 outline-none transition shadow-sm" 
                required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Foto de Perfil</label>
            <div class="mt-1 flex items-center justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-red-400 transition-colors cursor-pointer group">
                <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-red-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="flex text-sm text-gray-600">
                        <label for="foto_perfil" class="relative cursor-pointer bg-white rounded-md font-medium text-red-600 hover:text-red-500 focus-within:outline-none">
                            <span>Subir un archivo</span>
                            <input id="foto_perfil" name="foto_perfil" type="file" class="sr-only" accept="image/*">
                        </label>
                        <p class="pl-1">o arrastrar y soltar</p>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG hasta 2MB</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
            <button type="submit" class="bg-[#1b1b18] text-white px-8 py-2.5 rounded-full font-medium hover:bg-black transition-all shadow-md active:scale-95">
                Guardar Estudiante
            </button>
            <a href="{{ route('estudiantes.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-800 transition">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection