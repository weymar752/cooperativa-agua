<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AlertaConsumoController extends Controller
{
    public function index(): JsonResponse
    {
        $alertas = DB::table('alertas_consumo')
            ->join('medidores', 'alertas_consumo.id_medidor', '=', 'medidores.id_medidor')
            ->join('lecturas', 'alertas_consumo.id_lectura', '=', 'lecturas.id_lectura')
            ->select(
                'alertas_consumo.id_alerta_consumo',
                'alertas_consumo.id_medidor',
                'alertas_consumo.id_lectura',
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
            ->paginate(20);

        return response()->json($alertas);
    }
}
