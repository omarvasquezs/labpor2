<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Etapa;
use Illuminate\Http\Request;

class EtapaController extends Controller
{
    public function index()
    {
        return Etapa::latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'orden' => 'required|string', // mapped to codigo_orden
            'nombre' => 'required|string',
            'estado' => 'required|string',
            'bloqueado' => 'boolean',
        ]);

        $etapa = Etapa::create([
            'codigo_orden' => $validated['orden'],
            'nombre' => $validated['nombre'],
            'estado' => $validated['estado'],
            'bloqueado' => $request->bloqueado ?? false,
        ]);

        return response()->json($etapa, 201);
    }

    public function show(Etapa $etapa)
    {
        return $etapa;
    }

    public function update(Request $request, Etapa $etapa)
    {
        $etapa->update($request->all());
        return response()->json($etapa);
    }

    public function destroy(Etapa $etapa)
    {
        $etapa->delete();
        return response()->json(null, 204);
    }
}
