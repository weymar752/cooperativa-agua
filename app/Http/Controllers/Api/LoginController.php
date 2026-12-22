<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'correo' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Los datos enviados no son válidos.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $credentials = $validator->validated();
        $user = DB::table('usuarios')
            ->join('roles', 'usuarios.id_rol', '=', 'roles.id_rol')
            ->where('usuarios.correo', $credentials['correo'])
            ->where('usuarios.estado', 'activo')
            ->select(
                'usuarios.id_usuario',
                'usuarios.nombre',
                'usuarios.correo',
                'usuarios.password',
                'roles.nombre as rol',
            )
            ->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'El correo o la contraseña no son correctos.',
            ], 401);
        }

        return response()->json([
            'message' => 'Inicio de sesión exitoso.',
            'usuario' => [
                'id_usuario' => $user->id_usuario,
                'nombre' => $user->nombre,
                'correo' => $user->correo,
                'rol' => $user->rol,
            ],
        ]);
    }
}
