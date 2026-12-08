<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Participante;
use Illuminate\Http\Request;

class ParticipanteController extends Controller
{
    public function index()
    {
        return response()->json(Participante::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string',
            'apellido' => 'required|string',
            'ciudad' => 'nullable|string',
            'categoria' => 'nullable|string',
            'numero_rifa' => 'nullable|integer',
        ]);

        $participante = Participante::create($validated);

        return response()->json([
            'status' => 'ok',
            'mensaje' => 'Participante registrado correctamente',
            'data' => $participante
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $participante = Participante::find($id);

        if (!$participante) {
            return response()->json(['mensaje' => 'Participante no encontrado'], 404);
        }

        $participante->update($request->only(['nombre', 'apellido', 'ciudad', 'categoria', 'numero_rifa']));

        return response()->json([
            'status' => 'ok',
            'mensaje' => 'Participante actualizado correctamente',
            'data' => $participante
        ], 200);
    }

    public function destroy($id)
    {
        $participante = Participante::find($id);

        if (!$participante) {
            return response()->json(['mensaje' => 'Participante no encontrado'], 404);
        }

        $participante->delete();

        return response()->json([
            'status' => 'ok',
            'mensaje' => 'Participante eliminado correctamente'
        ], 200);
    }
}