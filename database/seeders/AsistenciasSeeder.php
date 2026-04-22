<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Asistencia;
use App\Models\Jugador;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AsistenciasSeeder extends Seeder
{
    public function run(): void
    {
        // Limpia la tabla antes de insertar nuevos registros
        DB::table('asistencias')->truncate();

        $jugadoras = Jugador::where('equipo_id', 5)->get(); // Reemplaza 1 con el ID de tu equipo

        $anio = 2025;

        $meses = [
            'enero' => 1,
            'febrero' => 2,
            'marzo' => 3,
            'abril' => 4,
            'mayo' => 5,
            'junio' => 6,
            'julio' => 7,
            'agosto' => 8,
            'septiembre' => 9,
            'octubre' => 10,
            'noviembre' => 11,
            'diciembre' => 12,
        ];

        foreach ($meses as $nombreMes => $numeroMes) {
            $inicio = Carbon::create($anio, $numeroMes, 1);
            $fin = $inicio->copy()->endOfMonth();

            $fechas = [];
            while ($inicio->lte($fin)) {
                // Días martes (2), jueves (4) y viernes (5)
                if (in_array($inicio->dayOfWeekIso, [2, 4, 5])) {
                    $fechas[] = $inicio->copy();
                }
                $inicio->addDay();
            }

            foreach ($jugadoras as $jugadora) {
                foreach ($fechas as $fecha) {
                    Asistencia::create([
                        'jugador_id' => $jugadora->id,
                        'mes' => ucfirst($nombreMes),
                        'fecha' => $fecha->toDateString(),
                        'asistidos' => 1,
                        'comportamiento' => 'Regular',
                    ]);
                }
            }

            echo "✅ Asistencias creadas para $nombreMes\n";
        }

        echo "🎉 Tabla 'asistencias' reiniciada y registros generados para todo el año $anio.\n";
    }
}
