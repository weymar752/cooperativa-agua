<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AlertaConsumoController extends Controller
{
    public function index(): View
    {
        $alertas = DB::table('alertas_consumo')
            ->join('medidores', 'alertas_consumo.id_medidor', '=', 'medidores.id_medidor')
            ->join('lecturas', 'alertas_consumo.id_lectura', '=', 'lecturas.id_lectura')
            ->select(
                'alertas_consumo.id_alerta_consumo',
                'alertas_consumo.consumo_m3',
                'alertas_consumo.brecha_m3',
                'alertas_consumo.estado',
                'alertas_consumo.fecha_generacion',
                'medidores.codigo',
                'medidores.domicilio',
                'medidores.limite_m3',
                'lecturas.fecha_lectura',
                'lecturas.valor_m3',
            )
            ->orderByDesc('alertas_consumo.fecha_generacion')
            ->orderByDesc('alertas_consumo.id_alerta_consumo')
            ->paginate(15);

        $resumen = DB::table('alertas_consumo')
            ->selectRaw('COUNT(*) AS total, COALESCE(SUM(brecha_m3), 0) AS brecha_total')
            ->first();

        return view('alertas.index', compact('alertas', 'resumen'));
    }
}
