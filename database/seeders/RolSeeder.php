<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Administrador' => 'Gestiona roles, usuarios y medidores.',
            'Operador' => 'Registra lecturas y atiende alertas de consumo.',
        ];

        foreach ($roles as $nombre => $descripcion) {
            $rol = DB::table('roles')->where('nombre', $nombre)->first();

            if ($rol) {
                DB::table('roles')->where('id_rol', $rol->id_rol)->update([
                    'descripcion' => $descripcion,
                ]);
            } else {
                DB::table('roles')->insert([
                    'nombre' => $nombre,
                    'descripcion' => $descripcion,
                ]);
            }
        }
    }
}
