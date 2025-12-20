<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Etapa;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Default Stages (Etapas) linked to dummy orders or generic templates if not linked strictly
        // For correct linkage, stages need an Orden ID. 
        // Strategy: Create some generic "independent" stages or link them to specific dummy orders created later.
        // Given schema 'codigo_orden' is string, we can just use dummy codes.

        $stages = ['CORTE', 'IMPRESION', 'PEGADO', 'TROQUEL'];
        $orders = ['123456', '182291', '31FEB'];

        foreach ($orders as $orderCode) {
            foreach ($stages as $stageName) {
                Etapa::create([
                    'codigo_orden' => $orderCode,
                    'nombre' => $stageName,
                    'estado' => 'pendiente',
                    'bloqueado' => false,
                ]);
            }
        }
    }
}
