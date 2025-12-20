<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Solicitud;
use App\Models\Orden;
use App\Models\ProduccionRegistro;

class DashboardController extends Controller
{
    public function index()
    {
        // Calculate dashboard stats
        $activeSolicitudes = Solicitud::whereIn('estado', ['pendiente', 'en_progreso'])->count();
        $productionRate = 0; // Logic for this would be complex, simplified for now
        $completedOrders = Orden::where('estado', 'Completado')->whereMonth('updated_at', now()->month)->count();
        $activeUsers = \App\Models\User::count(); // Simplified acting users

        // Chart data: Solicitudes by Area (using Tipo Trabajo as proxy)
        $chartData = Solicitud::selectRaw('tipo_trabajo as label, count(*) as value')
            ->groupBy('tipo_trabajo')
            ->get();

        return response()->json([
            'stats' => [
                'activeSolicitudes' => $activeSolicitudes,
                'productionRate' => '98%', // Mocked for now or calculate based on good/merma
                'completedOrders' => $completedOrders,
                'activeUsers' => $activeUsers
            ],
            'chartData' => $chartData
        ]);
    }
}
