<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MedidorSeeder extends Seeder
{
    public function run(): void
    {
        $operadorId = DB::table('usuarios')
            ->where('correo', 'weymar2@gmail.com')
            ->value('id_usuario');

        if ($operadorId === null) {
            throw new RuntimeException('El usuario operador debe existir antes de crear medidores.');
        }

        $medidores = [
            [
                'codigo' => 'A',
                'domicilio' => 'Barrio Centro, casa 01',
                'limite_m3' => 20,
                'estado' => 'activo',
            ],
            [
                'codigo' => 'B',
                'domicilio' => 'Barrio Centro, casa 02',
                'limite_m3' => 20,
                'estado' => 'activo',
            ],
            [
                'codigo' => 'C',
                'domicilio' => 'Barrio Norte, casa 03',
                'limite_m3' => null,
                'estado' => 'activo',
            ],
        ];

        foreach ($medidores as $medidor) {
            $existente = DB::table('medidores')
                ->where('codigo', $medidor['codigo'])
                ->first();

            $datos = [
                ...$medidor,
                'id_usuario' => $operadorId,
            ];

            if ($existente) {
                DB::table('medidores')
                    ->where('id_medidor', $existente->id_medidor)
                    ->update($datos);
            } else {
                DB::table('medidores')->insert($datos);
            }
        }
    }
}
