<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class LecturaSeeder extends Seeder
{
    public function run(): void
    {
        $operadorId = DB::table('usuarios')
            ->where('correo', 'weymar2@gmail.com')
            ->value('id_usuario');

        if ($operadorId === null) {
            throw new RuntimeException('El usuario operador debe existir antes de crear lecturas.');
        }

        $fechaAnterior = today()->subMonth()->toDateString();
        $fechaActual = today()->toDateString();
        $lecturasPorMedidor = [
            'A' => 27,
            'B' => 20,
            'C' => 35,
        ];

        foreach ($lecturasPorMedidor as $codigo => $valorActual) {
            $medidor = DB::table('medidores')->where('codigo', $codigo)->first();

            if ($medidor === null) {
                throw new RuntimeException("No existe el medidor {$codigo} para registrar lecturas.");
            }

            $lecturas = [
                [
                    'id_medidor' => $medidor->id_medidor,
                    'id_usuario' => $operadorId,
                    'fecha_lectura' => $fechaAnterior,
                    'valor_m3' => 0,
                    'observacion' => 'Lectura inicial de referencia.',
                ],
                [
                    'id_medidor' => $medidor->id_medidor,
                    'id_usuario' => $operadorId,
                    'fecha_lectura' => $fechaActual,
                    'valor_m3' => $valorActual,
                    'observacion' => 'Lectura de muestra del periodo actual.',
                ],
            ];

            foreach ($lecturas as $lectura) {
                $existente = DB::table('lecturas')
                    ->where('id_medidor', $lectura['id_medidor'])
                    ->where('fecha_lectura', $lectura['fecha_lectura'])
                    ->first();

                if ($existente) {
                    DB::table('lecturas')
                        ->where('id_lectura', $existente->id_lectura)
                        ->update($lectura);
                } else {
                    DB::table('lecturas')->insert($lectura);
                }
            }
        }
    }
}
