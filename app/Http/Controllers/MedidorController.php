<?php

namespace App\Http\Controllers;

use App\Models\Medidor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MedidorController extends Controller
{
    public function index(): View
    {
        $medidores = Medidor::query()
            ->orderBy('codigo')
            ->paginate(10);
        $puedeEliminar = $this->isAdministrator(request());

        return view('medidor.index', compact('medidores', 'puedeEliminar'));
    }

    public function create(): View
    {
        return view('medidor.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validatedData($request);
        $datos['id_usuario'] = $request->user()->getAuthIdentifier();

        Medidor::query()->create($datos);

        return redirect()
            ->route('medidores.index')
            ->with('status', 'El domicilio fue registrado correctamente.');
    }

    public function edit(Medidor $medidor): View
    {
        return view('medidor.edit', compact('medidor'));
    }

    public function update(Request $request, Medidor $medidor): RedirectResponse
    {
        $medidor->update($this->validatedData($request, $medidor));

        return redirect()
            ->route('medidores.index')
            ->with('status', 'Los datos del domicilio fueron actualizados.');
    }

    public function destroy(Request $request, Medidor $medidor): RedirectResponse
    {
        abort_unless($this->isAdministrator($request), 403);

        $tieneLecturas = DB::table('lecturas')
            ->where('id_medidor', $medidor->getKey())
            ->exists();

        if ($tieneLecturas) {
            return redirect()
                ->route('medidores.index')
                ->with('error', 'No se puede eliminar este medidor porque ya tiene lecturas registradas.');
        }

        $medidor->delete();

        return redirect()
            ->route('medidores.index')
            ->with('status', 'El medidor fue eliminado.');
    }

    private function validatedData(Request $request, ?Medidor $medidor = null): array
    {
        return $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:255',
                Rule::unique('medidores', 'codigo')->ignore($medidor?->getKey(), 'id_medidor'),
            ],
            'domicilio' => ['required', 'string', 'max:255'],
            'limite_m3' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'estado' => ['required', Rule::in(['activo', 'inactivo'])],
        ]);
    }

    private function isAdministrator(Request $request): bool
    {
        return $request->user()->isAdministrator();
    }
}
