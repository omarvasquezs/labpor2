<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProduccionRegistro;
use Illuminate\Http\Request;

class ProduccionController extends Controller
{
    public function index()
    {
        return ProduccionRegistro::with(['etapa', 'operador'])->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'etapa' => 'required', // maps to etapa_id, might need looking up by name if string sent
            'operador' => 'nullable', // maps to operador_id
            'cantidadBuena' => 'required|integer',
            'merma' => 'integer',
            'notas' => 'nullable|string',
        ]);

        // Basic mapping logic, assuming frontend might send IDs or values to be looked up.
        // Ideally frontend sends IDs. For 'SearchableSelect', we configured values like 'corte' (string).
        // Since we are moving to DATA, we should expect IDs or map them.
        // For MVP/Demo continuity: if it's a string, try to find ID, else assume ID.
        
        $etapaId = $validated['etapa'];
        if (!is_numeric($etapaId)) {
             $e = \App\Models\Etapa::where('nombre', strtoupper($validated['etapa']))->first();
             $etapaId = $e ? $e->id : null;
        }

        $operadorId = $validated['operador'];
         if ($operadorId && !is_numeric($operadorId)) {
             // For demo 'op1', 'op2' mapped to seeding?
             // Seeder created 'juan@labpor.com'.
             if ($operadorId == 'op1') $operadorId = \App\Models\User::where('email', 'juan@labpor.com')->first()->id;
        }

        $produccion = ProduccionRegistro::create([
            'etapa_id' => $etapaId, // Needs to exist
            'operador_id' => $operadorId,
            'cantidad_buena' => $validated['cantidadBuena'],
            'merma' => $request->merma ?? 0,
            'notas' => $request->notas,
        ]);

        return response()->json($produccion, 201);
    }

    public function show(ProduccionRegistro $produccion)
    {
        return $produccion->load(['etapa', 'operador']);
    }

    public function update(Request $request, ProduccionRegistro $produccion)
    {
        $produccion->update($request->all());
        return response()->json($produccion);
    }

    public function destroy(ProduccionRegistro $produccion)
    {
        $produccion->delete();
        return response()->json(null, 204);
    }
}
