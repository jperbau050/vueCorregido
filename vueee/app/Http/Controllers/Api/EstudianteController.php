<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index()
    {
        // Cargamos los estudiantes con su curso relacionado
        return response()->json(Estudiante::with('curso')->get(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'   => 'required|string|max:255',
            'email'    => 'required|email|unique:estudiantes,email',
            'curso_id' => 'required|exists:cursos,id',
        ]);

        $estudiante = Estudiante::create($validated);
        return response()->json($estudiante->load('curso'), 201);
    }

    public function update(Request $request, $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        $validated = $request->validate([
            'nombre'   => 'required|string|max:255',
            'email'    => 'required|email|unique:estudiantes,email,' . $id,
            'curso_id' => 'required|exists:cursos,id',
        ]);

        $estudiante->update($validated);
        return response()->json($estudiante->load('curso'), 200);
    }

    public function destroy($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->delete();

        return response()->json(['mensaje' => 'Estudiante eliminado'], 200);
    }
}