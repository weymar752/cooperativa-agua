<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $medidores = DB::table('medidores')
            ->orderBy('codigo')
            ->get();

        $lecturasPorMedidor = DB::table('lecturas')
            ->whereIn('id_medidor', $medidores->pluck('id_medidor'))
            ->orderByDesc('fecha_lectura')
            ->orderByDesc('id_lectura')
            ->get()
            ->groupBy('id_medidor');

        $medidores->transform(function (object $medidor) use ($lecturasPorMedidor): object {
            $lecturas = $lecturasPorMedidor
                ->get($medidor->id_medidor, new Collection())
                ->take(2)
                ->values();

            $medidor->lectura_actual = $lecturas->get(0);
            $medidor->lectura_anterior = $lecturas->get(1);
            $medidor->consumo_m3 = null;

            if ($medidor->lectura_actual && $medidor->lectura_anterior) {
                $medidor->consumo_m3 = (float) $medidor->lectura_actual->valor_m3
                    - (float) $medidor->lectura_anterior->valor_m3;
            }

            $medidor->en_exceso = $medidor->limite_m3 !== null
                && $medidor->consumo_m3 !== null
                && $medidor->consumo_m3 > (float) $medidor->limite_m3;

            $medidor->brecha_m3 = $medidor->en_exceso
                ? $medidor->consumo_m3 - (float) $medidor->limite_m3
                : 0;

            return $medidor;
        });

        $alertas = $medidores->filter(fn (object $medidor): bool => $medidor->en_exceso)->values();

        $resumen = [
            'medidores' => $medidores->count(),
            'alertas' => $alertas->count(),
            'consumo_total' => $medidores->sum(fn (object $medidor): float => $medidor->consumo_m3 ?? 0),
            'brecha_total' => $alertas->sum('brecha_m3'),
        ];

        return view('home', compact('medidores', 'alertas', 'resumen'));
    }
}
