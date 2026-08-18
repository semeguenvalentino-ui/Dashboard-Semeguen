@extends('AdminLTE')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-bold tracking-tight text-[#1b1b18]">Estudiantes</h1>
        <p class="text-gray-500 text-sm mt-1">Gestiona la información de los alumnos matriculados.</p>
    </div>
    
    <div class="flex items-center gap-4">
        <form action="{{ route('estudiantes.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="search" placeholder="Buscar por nombre..." 
                class="px-4 py-2 border border-[#e3e3e0] rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all">
            <button type="submit" class="bg-gray-100 p-2 rounded-full hover:bg-gray-200 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </form>
        <a href="{{ route('estudiantes.create') }}" class="bg-[#1b1b18] text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-black transition-all">
            + Nuevo Registro
        </a>
    </div>
</div>

<div class="bg-white border border-[#e3e3e0] rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse" id="tablaEstudiantes">
        <thead>
            <tr class="bg-gray-50/50 border-b border-[#e3e3e0]">
                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">ID</th>
                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">Nombre Completo</th>
                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">DNI</th>
                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500 text-right">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#e3e3e0]">
            @forelse($estudiantes as $estudiante)
            <tr class="hover:bg-gray-50/50 transition-colors group">
                <td class="px-6 py-4">
                    @if($estudiante->foto_perfil)
                        <img src="{{ asset('storage/' . $estudiante->foto_perfil) }}" 
                             alt="Foto de {{ $estudiante->nombre }}"
                             class="w-12 h-12 rounded-xl object-cover border border-gray-200 shadow-sm">
                    @else
                        <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-red-400 font-bold border border-red-100">
                            {{ substr($estudiante->nombre, 0, 1) }}
                        </div>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <a href="{{ route('estudiantes.show', $estudiante->id) }}" class="hover:underline">
                        <div class="text-sm font-semibold text-[#1b1b18]">{{ $estudiante->nombre }} {{ $estudiante->apellido }}</div>
                    </a>
                    <div class="text-xs text-gray-400">{{ $estudiante->fecha_nacimiento }}</div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600 font-mono">
                    {{ $estudiante->dni }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex justify-end items-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('estudiantes.show', $estudiante->id) }}" 
                           class="text-gray-400 hover:text-[#1b1b18] transition-colors" 
                           title="Ver detalles">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </a>

                        <a href="{{ route('estudiantes.edit', $estudiante->id) }}" class="text-blue-600 hover:text-blue-900 transition-colors" title="Editar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </a>

                        <form action="{{ route('estudiantes.destroy', $estudiante->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar a este estudiante?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 transition-colors" title="Eliminar">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <p class="text-gray-500 text-sm">No se encontraron estudiantes registrados.</p>
                        <a href="{{ route('estudiantes.create') }}" class="text-red-500 text-sm font-semibold mt-2 hover:underline">Registra el primero aquí</a>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Confirmar que jQuery carga correctamente
        console.log("jQuery listo!");

        // Activar DataTables en la tabla con el ID correspondiente
        $('#tablaEstudiantes').DataTable({
            "language": {
                "lengthMenu": "Mostrar " + 
                    '<select class="custom-select custom-select-sm form-control form-control-sm">' +
                    '<option value="5">5</option>' +
                    '<option value="10">10</option>' +
                    '<option value="-1">Todos</option>' +
                    '</select>' + " registros",
                "zeroRecords": "No se encontraron resultados",
                "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                "infoFiltered": "(filtrado de un total de _MAX_ registros)",
                "sSearch": "Buscar:",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Último",
                    "sNext": "Siguiente",
                    "sPrevious": "Anterior"
                },
                "sProcessing": "Procesando...",
            }
        });
    });
</script>
@endpush