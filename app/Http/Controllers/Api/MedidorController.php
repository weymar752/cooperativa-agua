<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medidor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MedidorController extends Controller
{
    public function index(): JsonResponse
    {
        $medidores = Medidor::query()
            ->withCount('lecturas')
            ->orderBy('codigo')
            ->paginate(20);

        return response()->json($medidores);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $this->validatedData($request);
        $datos['id_usuario'] = $request->user()->getAuthIdentifier();
        $medidor = Medidor::query()->create($datos);

        return response()->json([
            'message' => 'Medidor creado correctamente.',
            'data' => $medidor,
        ], 201);
    }

    public function show(Medidor $medidor): JsonResponse
    {
        return response()->json([
            'data' => $medidor->loadCount('lecturas'),
        ]);
    }

    public function update(Request $request, Medidor $medidor): JsonResponse
    {
        $medidor->update($this->validatedData($request, $medidor));

        return response()->json([
            'message' => 'Medidor actualizado correctamente.',
            'data' => $medidor->refresh(),
        ]);
    }

    public function destroy(Medidor $medidor): JsonResponse
    {
        if ($medidor->lecturas()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el medidor porque tiene lecturas registradas.',
            ], 409);
        }

        $medidor->delete();

        return response()->json([
            'message' => 'Medidor eliminado correctamente.',
        ]);
    }

    private function validatedData(Request $request, ?Medidor $medidor = null): array
    {
        $required = $medidor === null || ! $request->isMethod('PATCH')
            ? 'required'
            : 'sometimes';

        return $request->validate([
            'codigo' => [
                $required,
                'string',
                'max:255',
                Rule::unique('medidores', 'codigo')->ignore($medidor?->getKey(), 'id_medidor'),
            ],
            'domicilio' => [$required, 'string', 'max:255'],
            'limite_m3' => [$required, 'nullable', 'numeric', 'min:0', 'max:999999.99'],
            'estado' => [$required, Rule::in(['activo', 'inactivo'])],
        ]);
    }
}
