<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // Importante para debug

class CursoController extends Controller
{
    public function index()
    {
        // Devolvemos una colección JSON explícita
        return response()->json(Curso::all(), 200);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'descripcion' => 'nullable|string',
            ]);

            $curso = Curso::create($validated);
            
            // 201 significa "Created"
            return response()->json($curso, 201);

        } catch (\Exception $e) {
            // Si algo falla (como que falte una columna), lo veremos en el log de Sail
            Log::error("Error en store: " . $e->getMessage());
            return response()->json(['error' => 'Error al crear el curso'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $curso = Curso::findOrFail($id);

            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'descripcion' => 'nullable|string', 
            ]);

            $curso->update($validated);

            return response()->json($curso, 200);

        } catch (\Exception $e) {
            Log::error("Error en update: " . $e->getMessage());
            return response()->json(['error' => 'No se pudo actualizar'], 500);
        }
    }

    public function destroy($id)
    {
        // Cambiamos el Type Hint a $id para asegurar que lo encuentre o falle limpiamente
        $curso = Curso::findOrFail($id);
        $curso->delete();

        return response()->json(['mensaje' => 'Curso eliminado'], 200);
    }
}