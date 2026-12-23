<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        $usuarios = DB::table('usuarios')
            ->join('roles', 'usuarios.id_rol', '=', 'roles.id_rol')
            ->select(
                'usuarios.id_usuario',
                'usuarios.nombre',
                'usuarios.correo',
                'usuarios.estado',
                'roles.nombre as rol',
            )
            ->orderBy('usuarios.nombre')
            ->paginate(10);

        $currentUserId = auth()->id();

        return view('usuario.index', compact('usuarios', 'currentUserId'));
    }

    public function create(): View
    {
        $roles = $this->roles();

        return view('usuario.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        User::query()->create($this->validatedData($request));

        return redirect()
            ->route('usuarios.index')
            ->with('status', 'El usuario fue registrado correctamente.');
    }

    public function edit(User $usuario): View
    {
        $roles = $this->roles();

        return view('usuario.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $datos = $this->validatedData($request, $usuario);

        if ($request->user()->is($usuario)) {
            $rolNuevo = DB::table('roles')
                ->where('id_rol', $datos['id_rol'])
                ->value('nombre');

            if ($datos['estado'] !== 'activo' || $rolNuevo !== 'Administrador') {
                return back()
                    ->withInput($request->except(['password', 'password_confirmation']))
                    ->with('error', 'No puedes desactivar tu propia cuenta ni quitarte el rol de administrador.');
            }
        }

        $password = $datos['password'] ?? null;
        unset($datos['password']);

        $usuario->fill($datos);

        if ($password !== null && $password !== '') {
            $usuario->password = $password;
        }

        $usuario->save();

        return redirect()
            ->route('usuarios.index')
            ->with('status', 'Los datos del usuario fueron actualizados.');
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        if ($request->user()->is($usuario)) {
            return redirect()
                ->route('usuarios.index')
                ->with('error', 'No puedes eliminar la cuenta con la que has iniciado sesión.');
        }

        $tieneMedidores = DB::table('medidores')
            ->where('id_usuario', $usuario->getKey())
            ->exists();
        $tieneLecturas = DB::table('lecturas')
            ->where('id_usuario', $usuario->getKey())
            ->exists();

        if ($tieneMedidores || $tieneLecturas) {
            return redirect()
                ->route('usuarios.index')
                ->with('error', 'No se puede eliminar este usuario porque tiene medidores o lecturas asociados.');
        }

        $usuario->delete();

        return redirect()
            ->route('usuarios.index')
            ->with('status', 'El usuario fue eliminado.');
    }

    private function roles(): Collection
    {
        return DB::table('roles')
            ->select('id_rol', 'nombre')
            ->orderBy('nombre')
            ->get();
    }

    private function validatedData(Request $request, ?User $usuario = null): array
    {
        $passwordRules = $usuario === null
            ? ['required', 'string', 'min:8', 'confirmed']
            : ['nullable', 'string', 'min:8', 'confirmed'];

        return $request->validate([
            'id_rol' => ['required', 'integer', Rule::exists('roles', 'id_rol')],
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => [
                'required',
                'email',
                'max:255',
                Rule::unique('usuarios', 'correo')->ignore($usuario?->getKey(), 'id_usuario'),
            ],
            'password' => $passwordRules,
            'estado' => ['required', Rule::in(['activo', 'inactivo'])],
        ]);
    }
}
