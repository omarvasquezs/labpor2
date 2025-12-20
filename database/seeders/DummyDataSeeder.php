<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Solicitud;
use App\Models\Orden;
use App\Models\ProduccionRegistro;
use App\Models\Etapa;
use App\Models\User;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $designer = User::where('email', 'ivet@labpor.com')->first();
        $operator = User::where('email', 'juan@labpor.com')->first();

        // 1. Solicitudes
        Solicitud::create([
            'titulo' => 'Diseño Empaque Café',
            'cliente' => 'Café Altomayo',
            'tipo_trabajo' => 'Empaque',
            'designer_id' => $designer?->id,
            'estado' => 'pendiente',
            'fecha_solicitud' => now()->subDays(2),
            'fecha_entrega' => now()->addDays(5),
            'prioridad' => 'Alta',
        ]);

        Solicitud::create([
            'titulo' => 'Etiqueta Vino Tinto',
            'cliente' => 'Viña Tacama',
            'tipo_trabajo' => 'Etiqueta',
            'designer_id' => $designer?->id,
            'estado' => 'en_progreso',
            'fecha_solicitud' => now()->subDays(5),
            'fecha_entrega' => now()->addDays(2),
            'prioridad' => 'Media',
        ]);
        
        // Generate more random solicitudes
        for ($i = 0; $i < 15; $i++) {
             Solicitud::create([
                'titulo' => 'Solicitud #' . ($i + 1),
                'cliente' => 'Cliente ' . chr(65 + $i),
                'tipo_trabajo' => 'Generico',
                'designer_id' => $designer?->id,
                'estado' => ['pendiente', 'aprobado', 'rechazado'][rand(0, 2)],
                'fecha_solicitud' => now()->subDays(rand(1, 30)),
                'prioridad' => 'Baja',
             ]);
        }

        // 2. Ordenes
        Orden::create([
            'codigo' => '123456',
            'cliente' => 'Alicorp',
            'producto' => 'Cajas de Cereal',
            'cantidad' => 5000,
            'estado' => 'En Producción',
            'fecha_entrega' => now()->addDays(10),
            'progreso' => 45,
        ]);

        Orden::create([
            'codigo' => '182291',
            'cliente' => 'Gloria',
            'producto' => 'Etiquetas Leche',
            'cantidad' => 10000,
            'estado' => 'Pendiente',
            'fecha_entrega' => now()->addDays(20),
            'progreso' => 10,
        ]);
        
        Orden::create([
            'codigo' => '31FEB',
            'cliente' => 'Nestle',
            'producto' => 'Cajas Chocolate',
            'cantidad' => 2000,
            'estado' => 'Completado',
            'fecha_entrega' => now()->subDays(2),
            'progreso' => 100,
        ]);

        // 3. Produccion Registros
        // Find existing stages created in MasterDataSeeder
        $etapa = Etapa::where('nombre', 'CORTE')->first();
        
        if ($etapa) {
             ProduccionRegistro::create([
                'etapa_id' => $etapa->id,
                'operador_id' => $operator?->id,
                'maquina' => 'Guillotina Polar',
                'cantidad_buena' => 1000,
                'merma' => 50,
                'notas' => 'Corte inicial sin problemas',
            ]);
        }
    }
}
