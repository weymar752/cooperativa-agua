<?php

namespace App\Services;

use App\Models\Lectura;
use App\Models\Medidor;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LecturaService
{
    public function validateReadingOrder(array $datos, ?Lectura $lectura = null): void
    {
        $idMedidor = (int) $datos['id_medidor'];
        $fecha = $datos['fecha_lectura'];
        $valor = (float) $datos['valor_m3'];
        $query = Lectura::query()->where('id_medidor', $idMedidor);

        if ($lectura !== null) {
            $query->where('id_lectura', '!=', $lectura->getKey());
        }

        if ((clone $query)->whereDate('fecha_lectura', $fecha)->exists()) {
            throw ValidationException::withMessages([
                'fecha_lectura' => 'Ya existe una lectura para este medidor en esa fecha.',
            ]);
        }

        $anterior = (clone $query)
            ->whereDate('fecha_lectura', '<', $fecha)
            ->orderByDesc('fecha_lectura')
            ->orderByDesc('id_lectura')
            ->first();

        if ($anterior !== null && $valor < (float) $anterior->valor_m3) {
            throw ValidationException::withMessages([
                'valor_m3' => 'La lectura no puede ser menor que la lectura anterior del medidor.',
            ]);
        }

        $siguiente = (clone $query)
            ->whereDate('fecha_lectura', '>', $fecha)
            ->orderBy('fecha_lectura')
            ->orderBy('id_lectura')
            ->first();

        if ($siguiente !== null && $valor > (float) $siguiente->valor_m3) {
            throw ValidationException::withMessages([
                'valor_m3' => 'La lectura no puede ser mayor que una lectura posterior del medidor.',
            ]);
        }
    }

    public function syncAlertsForMeter(int $idMedidor): void
    {
        $medidor = Medidor::query()->findOrFail($idMedidor);
        $lecturas = Lectura::query()
            ->where('id_medidor', $idMedidor)
            ->orderBy('fecha_lectura')
            ->orderBy('id_lectura')
            ->get();
        $lecturasConAlerta = [];
        $anterior = null;

        foreach ($lecturas as $lectura) {
            if ($anterior !== null && $medidor->limite_m3 !== null) {
                $consumo = (float) $lectura->valor_m3 - (float) $anterior->valor_m3;
                $limite = (float) $medidor->limite_m3;

                if ($consumo > $limite) {
                    $existente = DB::table('alertas_consumo')
                        ->where('id_lectura', $lectura->getKey())
                        ->first();

                    $datosAlerta = [
                        'id_medidor' => $idMedidor,
                        'consumo_m3' => $consumo,
                        'brecha_m3' => $consumo - $limite,
                    ];

                    if ($existente !== null) {
                        DB::table('alertas_consumo')
                            ->where('id_alerta_consumo', $existente->id_alerta_consumo)
                            ->update($datosAlerta);
                    } else {
                        DB::table('alertas_consumo')->insert([
                            ...$datosAlerta,
                            'id_lectura' => $lectura->getKey(),
                            'estado' => 'pendiente',
                            'fecha_generacion' => now(),
                        ]);
                    }

                    $lecturasConAlerta[] = $lectura->getKey();
                }
            }

            $anterior = $lectura;
        }

        $alertasObsoletas = DB::table('alertas_consumo')
            ->where('id_medidor', $idMedidor);

        if ($lecturasConAlerta === []) {
            $alertasObsoletas->delete();
        } else {
            $alertasObsoletas->whereNotIn('id_lectura', $lecturasConAlerta)->delete();
        }
    }
}
