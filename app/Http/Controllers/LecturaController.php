<?php

namespace App\Http\Controllers;

use App\Models\Lectura;
use App\Models\Medidor;
use App\Services\LecturaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LecturaController extends Controller
{
    public function __construct(private readonly LecturaService $lecturaService) {}

    public function index(Request $request): View
    {
        $datosFiltro = $request->validate([
            'buscar' => ['nullable', 'string', 'max:255'],
            'medidor' => ['nullable', 'integer', Rule::exists('medidores', 'id_medidor')],
        ]);
        $buscar = trim($datosFiltro['buscar'] ?? '');
        $medidorSeleccionado = $datosFiltro['medidor'] ?? '';

        $consulta = Lectura::query()
            ->with(['medidor', 'usuario'])
            ->select('lecturas.*')
            ->selectSub(
                DB::table('lecturas as anterior')
                    ->select('anterior.valor_m3')
                    ->whereColumn('anterior.id_medidor', 'lecturas.id_medidor')
                    ->where(function ($query): void {
                        $query->whereColumn('anterior.fecha_lectura', '<', 'lecturas.fecha_lectura')
                            ->orWhere(function ($query): void {
                                $query->whereColumn('anterior.fecha_lectura', 'lecturas.fecha_lectura')
                                    ->whereColumn('anterior.id_lectura', '<', 'lecturas.id_lectura');
                            });
                    })
                    ->orderByDesc('anterior.fecha_lectura')
                    ->orderByDesc('anterior.id_lectura')
                    ->limit(1),
                'valor_anterior_m3',
            )
            ->orderByDesc('fecha_lectura')
            ->orderByDesc('id_lectura');

        if ($medidorSeleccionado !== '') {
            $consulta->where('id_medidor', $medidorSeleccionado);
        }

        if ($buscar !== '') {
            $consulta->whereHas('medidor', function ($query) use ($buscar): void {
                $query->where('codigo', 'like', "%{$buscar}%")
                    ->orWhere('domicilio', 'like', "%{$buscar}%");
            });
        }

        $lecturas = $consulta->paginate(10)->withQueryString();
        $lecturas->getCollection()->each(function (Lectura $lectura): void {
            $lectura->brecha_m3 = null;

            if ($lectura->valor_anterior_m3 !== null && $lectura->medidor->limite_m3 !== null) {
                $consumo = (float) $lectura->valor_m3 - (float) $lectura->valor_anterior_m3;
                $lectura->brecha_m3 = $consumo - (float) $lectura->medidor->limite_m3;
            }
        });
        $medidores = Medidor::query()->orderBy('codigo')->get();

        $puedeEliminar = $this->isAdministrator(request());

        return view('lectura.index', compact(
            'lecturas',
            'medidores',
            'puedeEliminar',
            'buscar',
            'medidorSeleccionado',
        ));
    }

    public function create(): View
    {
        $medidores = Medidor::query()
            ->where('estado', 'activo')
            ->orderBy('codigo')
            ->get();

        return view('lectura.create', compact('medidores'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validatedData($request);

        DB::transaction(function () use ($request, $datos): void {
            $medidor = Medidor::query()->findOrFail($datos['id_medidor']);

            if ($medidor->estado !== 'activo') {
                throw ValidationException::withMessages([
                    'id_medidor' => 'Solo se pueden registrar lecturas en medidores activos.',
                ]);
            }

            $this->lecturaService->validateReadingOrder($datos);

            Lectura::query()->create([
                ...$datos,
                'id_usuario' => $request->user()->getAuthIdentifier(),
            ]);

            $this->lecturaService->syncAlertsForMeter($medidor->getKey());
        });

        return redirect()
            ->route('lecturas.index')
            ->with('status', 'La lectura fue registrada correctamente.');
    }

    public function edit(Lectura $lectura): View
    {
        $medidores = Medidor::query()
            ->orderBy('codigo')
            ->get();

        return view('lectura.edit', compact('lectura', 'medidores'));
    }

    public function update(Request $request, Lectura $lectura): RedirectResponse
    {
        $datos = $this->validatedData($request);
        $medidorAnteriorId = $lectura->id_medidor;

        DB::transaction(function () use ($datos, $lectura, $medidorAnteriorId): void {
            $this->lecturaService->validateReadingOrder($datos, $lectura);

            $lectura->update($datos);

            $this->lecturaService->syncAlertsForMeter($medidorAnteriorId);

            if ((int) $datos['id_medidor'] !== (int) $medidorAnteriorId) {
                $this->lecturaService->syncAlertsForMeter((int) $datos['id_medidor']);
            }
        });

        return redirect()
            ->route('lecturas.index')
            ->with('status', 'La lectura fue actualizada correctamente.');
    }

    public function destroy(Request $request, Lectura $lectura): RedirectResponse
    {
        abort_unless($this->isAdministrator($request), 403);

        $medidorId = $lectura->id_medidor;

        DB::transaction(function () use ($lectura, $medidorId): void {
            DB::table('alertas_consumo')
                ->where('id_lectura', $lectura->getKey())
                ->delete();

            $lectura->delete();
            $this->lecturaService->syncAlertsForMeter($medidorId);
        });

        return redirect()
            ->route('lecturas.index')
            ->with('status', 'La lectura fue eliminada y se actualizaron las alertas del medidor.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'id_medidor' => ['required', 'integer', Rule::exists('medidores', 'id_medidor')],
            'fecha_lectura' => ['required', 'date_format:Y-m-d'],
            'valor_m3' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'observacion' => ['required', 'string', 'max:255'],
        ]);
    }

    private function isAdministrator(Request $request): bool
    {
        return $request->user()->isAdministrator();
    }
}
