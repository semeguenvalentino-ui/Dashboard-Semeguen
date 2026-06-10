<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Estudiante;
use Illuminate\Support\Facades\Storage;

class EstudianteController extends Controller
{
    /**
     * Muestra el listado de estudiantes.
     */
    public function index()
    {
        $estudiantes = Estudiante::all(); 
        return view('estudiantes.index', compact('estudiantes'));
    }

    /**
     * Muestra el formulario para crear un nuevo estudiante.
     */
    public function create()
    {
        return view('estudiantes.create');
    }

    /**
     * Guarda el nuevo estudiante en la base de datos.
     */
    public function store(Request $request)
{
    // Esto detendrá el código y te mostrará qué datos están llegando. 
    // Si al presionar "Guardar" ves los datos, el formulario está bien.
    // dd($request->all()); 

    $request->validate([
        'nombre' => 'required|string|max:255',
        'apellido' => 'required|string|max:255',
        'dni' => 'required|unique:estudiantes,dni',
        'fecha_nacimiento' => 'required|date',
        'foto_perfil' => 'nullable|image|max:2048',
    ]);

    $data = $request->all();

    if ($request->hasFile('foto_perfil')) {
        // Guardamos la foto y obtenemos la ruta
        $data['foto_perfil'] = $request->file('foto_perfil')->store('estudiantes', 'public');
    }

    // Usamos un try-catch para capturar errores de base de datos
    try {
        Estudiante::create($data);
        return redirect()->route('estudiantes.index')->with('success', 'Guardado con éxito');
    } catch (\Exception $e) {
        // Si hay un error (ej: columna falta en BD), esto te lo dirá
        dd("Error al guardar: " . $e->getMessage());
    }
}

    /**
     * Muestra el formulario para editar un estudiante existente.
     */
    public function edit(string $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        return view('estudiantes.edit', compact('estudiante'));
    }

    /**
     * Actualiza los datos del estudiante.
     */
    public function update(Request $request, string $id)
{
    $estudiante = Estudiante::findOrFail($id);

    // 1. Validación: Ignoramos el DNI del estudiante actual para que no diga "ya existe"
    $request->validate([
        'nombre' => 'required|string|max:255',
        'apellido' => 'required|string|max:255',
        'dni' => 'required|unique:estudiantes,dni,' . $id,
        'fecha_nacimiento' => 'required|date',
        'foto_perfil' => 'nullable|image|max:2048',
    ]);

    // 2. Tomamos todos los datos del formulario
    $data = $request->all();

    // 3. Gestión de la imagen
    if ($request->hasFile('foto_perfil')) {
        // Borrar foto vieja si existe
        if ($estudiante->foto_perfil) {
            \Storage::disk('public')->delete($estudiante->foto_perfil);
        }
        // Guardar la nueva
        $data['foto_perfil'] = $request->file('foto_perfil')->store('estudiantes', 'public');
    }

    // 4. Actualización final
    $estudiante->update($data);

    return redirect()->route('estudiantes.index')->with('success', 'Estudiante actualizado con éxito.');
}

    /**
     * Elimina al estudiante y su foto.
     */
    public function destroy(string $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        if ($estudiante->foto_perfil) {
            Storage::disk('public')->delete($estudiante->foto_perfil);
        }

        $estudiante->delete();
        return redirect()->route('estudiantes.index')->with('success', 'Estudiante eliminado correctamente.');
    }
    public function show(string $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        return view('estudiantes.show', compact('estudiante'));
    }
}