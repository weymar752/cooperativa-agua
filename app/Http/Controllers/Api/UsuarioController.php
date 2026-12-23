<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(): JsonResponse
    {
        $usuarios = DB::table('usuarios')
            ->join('roles', 'usuarios.id_rol', '=', 'roles.id_rol')
            ->select(
                'usuarios.id_usuario',
                'usuarios.id_rol',
                'usuarios.nombre',
                'usuarios.correo',
                'usuarios.estado',
                'roles.nombre as rol',
            )
            ->orderBy('usuarios.nombre')
            ->paginate(20);

        return response()->json($usuarios);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $this->validatedData($request);
        $usuario = User::query()->create($datos);

        return response()->json([
            'message' => 'Usuario creado correctamente.',
            'data' => $this->userData($usuario),
        ], 201);
    }

    public function show(User $usuario): JsonResponse
    {
        return response()->json([
            'data' => $this->userData($usuario),
        ]);
    }

    public function update(Request $request, User $usuario): JsonResponse
    {
        $datos = array_merge([
            'id_rol' => $usuario->id_rol,
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
            'estado' => $usuario->estado,
        ], $this->validatedData($request, $usuario));

        if ($request->user()->is($usuario)) {
            $rolNuevo = DB::table('roles')
                ->where('id_rol', $datos['id_rol'])
                ->value('nombre');

            if ($datos['estado'] !== 'activo' || $rolNuevo !== 'Administrador') {
                return response()->json([
                    'message' => 'No puedes desactivar tu propia cuenta ni quitarte el rol de administrador.',
                ], 422);
            }
        }

        $password = $datos['password'] ?? null;
        unset($datos['password']);
        $usuario->fill($datos);

        if ($password !== null && $password !== '') {
            $usuario->password = $password;
        }

        $usuario->save();

        return response()->json([
            'message' => 'Usuario actualizado correctamente.',
            'data' => $this->userData($usuario->refresh()),
        ]);
    }

    public function destroy(Request $request, User $usuario): JsonResponse
    {
        if ($request->user()->is($usuario)) {
            return response()->json([
                'message' => 'No puedes eliminar la cuenta con la que has iniciado sesión.',
            ], 409);
        }

        $tieneMedidores = DB::table('medidores')
            ->where('id_usuario', $usuario->getKey())
            ->exists();
        $tieneLecturas = DB::table('lecturas')
            ->where('id_usuario', $usuario->getKey())
            ->exists();

        if ($tieneMedidores || $tieneLecturas) {
            return response()->json([
                'message' => 'No se puede eliminar este usuario porque tiene medidores o lecturas asociados.',
            ], 409);
        }

        $usuario->delete();

        return response()->json([
            'message' => 'Usuario eliminado correctamente.',
        ]);
    }

    private function validatedData(Request $request, ?User $usuario = null): array
    {
        $required = $usuario === null || ! $request->isMethod('PATCH')
            ? 'required'
            : 'sometimes';
        $passwordRules = $usuario === null
            ? ['required', 'string', 'min:8', 'confirmed']
            : ['sometimes', 'required', 'string', 'min:8', 'confirmed'];

        return $request->validate([
            'id_rol' => [$required, 'integer', Rule::exists('roles', 'id_rol')],
            'nombre' => [$required, 'string', 'max:255'],
            'correo' => [
                $required,
                'email',
                'max:255',
                Rule::unique('usuarios', 'correo')->ignore($usuario?->getKey(), 'id_usuario'),
            ],
            'password' => $passwordRules,
            'estado' => [$required, Rule::in(['activo', 'inactivo'])],
        ]);
    }

    private function userData(User $usuario): array
    {
        return [
            'id_usuario' => $usuario->id_usuario,
            'id_rol' => $usuario->id_rol,
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
            'estado' => $usuario->estado,
            'rol' => DB::table('roles')->where('id_rol', $usuario->id_rol)->value('nombre'),
        ];
    }
}
