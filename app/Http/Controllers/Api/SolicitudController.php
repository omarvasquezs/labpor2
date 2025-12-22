<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Solicitud;
use Illuminate\Http\Request;

class SolicitudController extends Controller
{
    public function index()
    {
        return Solicitud::with(['designer', 'orden'])->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'orden_id' => 'required|exists:ordenes,id',
            'designer_id' => 'nullable|exists:users,id',
            'estado' => 'required|string',
            'fecha_inicio' => 'nullable|date',
            'fecha_aprobacion' => 'nullable|date',
            // Optional/Legacy
            'titulo' => 'nullable|string',
            'cliente' => 'nullable|string',
            'tipo_trabajo' => 'nullable|string',
        ]);

        $validated['fecha_solicitud'] = now();
        
        $solicitud = Solicitud::create($validated);

        return response()->json($solicitud, 201);
    }

    public function show(Solicitud $solicitud)
    {
        return $solicitud->load(['designer', 'orden']);
    }

    public function update(Request $request, Solicitud $solicitud)
    {
        $validated = $request->validate([
            'orden_id' => 'exists:ordenes,id',
            'designer_id' => 'nullable|exists:users,id',
            'estado' => 'string',
            'fecha_inicio' => 'nullable|date',
            'fecha_aprobacion' => 'nullable|date',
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
