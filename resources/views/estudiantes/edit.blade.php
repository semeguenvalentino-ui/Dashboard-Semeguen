@extends('layouts.app')

@section('content')
    <h1>Editar Estudiante</h1>

    <form action="{{ route('estudiantes.update', $estudiante->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $estudiante->nombre }}">
        </div>
        
        <div class="mb-3">
            <label>Foto actual</label><br>
            <img src="{{ asset('storage/' . $estudiante->foto_perfil) }}" width="100" class="mb-2">
            <input type="file" name="foto_perfil" class="form-control">
            <input type="text" name="apellido" value="{{ old('apellido', $estudiante->apellido) }}">
            <input type="text" name="dni" value="{{ old('dni', $estudiante->dni) }}">
            <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $estudiante->fecha_nacimiento) }}">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
@endsection