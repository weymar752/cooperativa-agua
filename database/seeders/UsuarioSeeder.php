<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $roles = DB::table('roles')->pluck('id_rol', 'nombre');
        $administradorId = $roles->get('Administrador');
        $operadorId = $roles->get('Operador');

        if ($administradorId === null || $operadorId === null) {
            throw new RuntimeException('Los roles deben existir antes de crear los usuarios.');
        }

        $usuarios = [
            [
                'id_rol' => $administradorId,
                'nombre' => 'weymar Admin',
                'correo' => 'weymar@gmail.com',
                'estado' => 'activo',
            ],
            [
                'id_rol' => $operadorId,
                'nombre' => 'weymar Operador',
                'correo' => 'weymar2@gmail.com',
                'estado' => 'activo',
            ],
        ];

        foreach ($usuarios as $usuario) {
            $existente = DB::table('usuarios')
                ->where('correo', $usuario['correo'])
                ->first();

            $datos = [
                ...$usuario,
                'password' => Hash::make('admin123'),
            ];

            if ($existente) {
                DB::table('usuarios')
                    ->where('id_usuario', $existente->id_usuario)
                    ->update($datos);
            } else {
                DB::table('usuarios')->insert($datos);
            }
        }
    }
}
