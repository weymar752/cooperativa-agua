<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lectura;
use App\Models\Medidor;
use App\Services\LecturaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LecturaController extends Controller
{
    public function __construct(private readonly LecturaService $lecturaService) {}

    public function index(Request $request): JsonResponse
    {
        $datosFiltro = $request->validate([
            'medidor' => ['nullable', 'integer', Rule::exists('medidores', 'id_medidor')],
        ]);

        $consulta = Lectura::query()
            ->with(['medidor', 'usuario'])
            ->orderByDesc('fecha_lectura')
            ->orderByDesc('id_lectura');

        if (isset($datosFiltro['medidor'])) {
            $consulta->where('id_medidor', $datosFiltro['medidor']);
        }

        return response()->json($consulta->paginate(20)->withQueryString());
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $this->validatedData($request);

        $lectura = DB::transaction(function () use ($request, $datos): Lectura {
            $medidor = Medidor::query()->findOrFail($datos['id_medidor']);

            if ($medidor->estado !== 'activo') {
                throw ValidationException::withMessages([
                    'id_medidor' => 'Solo se pueden registrar lecturas en medidores activos.',
                ]);
            }

            $this->lecturaService->validateReadingOrder($datos);

            $lectura = Lectura::query()->create([
                ...$datos,
                'id_usuario' => $request->user()->getAuthIdentifier(),
            ]);

            $this->lecturaService->syncAlertsForMeter($medidor->getKey());

            return $lectura;
        });

        return response()->json([
            'message' => 'Lectura registrada correctamente.',
            'data' => $lectura->load(['medidor', 'usuario']),
        ], 201);
    }

    public function show(Lectura $lectura): JsonResponse
    {
        return response()->json([
            'data' => $lectura->load(['medidor', 'usuario']),
        ]);
    }

    public function update(Request $request, Lectura $lectura): JsonResponse
    {
        $datos = array_merge([
            'id_medidor' => $lectura->id_medidor,
            'fecha_lectura' => $lectura->fecha_lectura->toDateString(),
            'valor_m3' => $lectura->valor_m3,
            'observacion' => $lectura->observacion,
        ], $this->validatedData($request, true));
        $medidorAnteriorId = (int) $lectura->id_medidor;

        DB::transaction(function () use ($datos, $lectura, $medidorAnteriorId): void {
            $this->lecturaService->validateReadingOrder($datos, $lectura);
            $lectura->update($datos);
            $this->lecturaService->syncAlertsForMeter($medidorAnteriorId);

            if ((int) $datos['id_medidor'] !== $medidorAnteriorId) {
                $this->lecturaService->syncAlertsForMeter((int) $datos['id_medidor']);
            }
        });

        return response()->json([
            'message' => 'Lectura actualizada correctamente.',
            'data' => $lectura->refresh()->load(['medidor', 'usuario']),
        ]);
    }

    public function destroy(Lectura $lectura): JsonResponse
    {
        $medidorId = (int) $lectura->id_medidor;

        DB::transaction(function () use ($lectura, $medidorId): void {
            DB::table('alertas_consumo')
                ->where('id_lectura', $lectura->getKey())
                ->delete();

            $lectura->delete();
            $this->lecturaService->syncAlertsForMeter($medidorId);
        });

        return response()->json([
            'message' => 'Lectura eliminada y alertas relacionadas actualizadas.',
        ]);
    }

    private function validatedData(Request $request, bool $updating = false): array
    {
        $required = ! $updating || ! $request->isMethod('PATCH')
            ? 'required'
            : 'sometimes';

        return $request->validate([
            'id_medidor' => [$required, 'integer', Rule::exists('medidores', 'id_medidor')],
            'fecha_lectura' => [$required, 'date_format:Y-m-d'],
            'valor_m3' => [$required, 'numeric', 'min:0', 'max:999999.99'],
            'observacion' => [$required, 'string', 'max:255'],
        ]);
    }
}
