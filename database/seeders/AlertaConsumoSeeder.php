<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlertaConsumoSeeder extends Seeder
{
    public function run(): void
    {
        $medidores = DB::table('medidores')
            ->whereNotNull('limite_m3')
            ->get();

        foreach ($medidores as $medidor) {
            $lecturas = DB::table('lecturas')
                ->where('id_medidor', $medidor->id_medidor)
                ->orderByDesc('fecha_lectura')
                ->orderByDesc('id_lectura')
                ->limit(2)
                ->get();

            if ($lecturas->count() < 2) {
                continue;
            }

            $lecturaActual = $lecturas[0];
            $lecturaAnterior = $lecturas[1];
            $consumo = $lecturaActual->valor_m3 - $lecturaAnterior->valor_m3;

            if ($consumo <= $medidor->limite_m3) {
                continue;
            }

            DB::table('alertas_consumo')->updateOrInsert(
                ['id_lectura' => $lecturaActual->id_lectura],
                [
                    'id_medidor' => $medidor->id_medidor,
                    'consumo_m3' => $consumo,
                    'brecha_m3' => $consumo - $medidor->limite_m3,
                    'estado' => 'pendiente',
                    'fecha_generacion' => now(),
                ],
            );
        }
    }
}
