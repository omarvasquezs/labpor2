<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Orden;
use Illuminate\Http\Request;

class OrdenController extends Controller
{
    public function index()
    {
        return Orden::latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo' => 'required|unique:ordenes,codigo',
            'cliente' => 'required|string',
            'producto' => 'required|string',
            'cantidad' => 'required|integer',
            'fecha_entrega' => 'required|date',
        ]);

        $validated['estado'] = 'Pendiente';
        $validated['progreso'] = 0;

        $orden = Orden::create($validated);

        return response()->json($orden, 201);
    }

    public function show(Orden $orden)
    {
        return $orden;
    }

    public function update(Request $request, Orden $orden)
    {
        $orden->update($request->all());
        return response()->json($orden);
    }

    public function destroy(Orden $orden)
    {
        $orden->delete();
        return response()->json(null, 204);
    }
}
