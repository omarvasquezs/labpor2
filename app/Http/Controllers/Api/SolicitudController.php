<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Solicitud;
use Illuminate\Http\Request;

class SolicitudController extends Controller
{
    public function index()
    {
        return Solicitud::with('designer')->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string',
            'cliente' => 'required|string',
            'tipo_trabajo' => 'required|string',
            'designer_id' => 'nullable|exists:users,id',
            'fecha_entrega' => 'nullable|date',
            'prioridad' => 'nullable|string',
        ]);

        $validated['fecha_solicitud'] = now();
        $validated['estado'] = 'pendiente';

        $solicitud = Solicitud::create($validated);

        return response()->json($solicitud, 201);
    }

    public function show(Solicitud $solicitud)
    {
        return $solicitud->load('designer');
    }

    public function update(Request $request, Solicitud $solicitud)
    {
        $validated = $request->validate([
            'titulo' => 'string',
            'cliente' => 'string',
            'tipo_trabajo' => 'string',
            'estado' => 'string',
            'designer_id' => 'nullable|exists:users,id',
        ]);

        $solicitud->update($validated);

        return response()->json($solicitud);
    }

    public function destroy(Solicitud $solicitud)
    {
        $solicitud->delete();
        return response()->json(null, 204);
    }
}
