<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActividadesSeeder extends Seeder
{
    public function run(): void
    {
        $actividades = [

            /*
            |--------------------------------------------------------------------------
            | 🟢 CANASTA PEQUEÑA
            |--------------------------------------------------------------------------
            */

            // 🏀 BOTE
            ['nombre'=>'Bote con mano débil','descripcion'=>'Control con mano no dominante.','tipo_edad'=>'peques','categoria'=>'bote'],
            ['nombre'=>'Bote de retirada','descripcion'=>'Paso atrás para generar espacio.','tipo_edad'=>'peques','categoria'=>'bote'],
            ['nombre'=>'Run and slow / Slow and run','descripcion'=>'Cambios de ritmo ofensivos.','tipo_edad'=>'peques','categoria'=>'bote'],
            ['nombre'=>'Bote entre piernas / por la espalda','descripcion'=>'Cambios básicos protegiendo balón.','tipo_edad'=>'peques','categoria'=>'bote'],
            ['nombre'=>'Entrada paso perdido','descripcion'=>'Paso largo para ganar ventaja.','tipo_edad'=>'peques','categoria'=>'bote'],
            ['nombre'=>'Entradas con mano débil','descripcion'=>'Finalización con mano no dominante.','tipo_edad'=>'peques','categoria'=>'bote'],
            ['nombre'=>'Euro step (sin contacto)','descripcion'=>'Cambio lateral en penetración.','tipo_edad'=>'peques','categoria'=>'bote'],
            ['nombre'=>'Aro pasado','descripcion'=>'Finalización usando el aro como protección.','tipo_edad'=>'peques','categoria'=>'bote'],
            ['nombre'=>'Reverso','descripcion'=>'Entrada cambiando lado del aro.','tipo_edad'=>'peques','categoria'=>'bote'],
            ['nombre'=>'Paso cero aplicado a entrada','descripcion'=>'Aplicación reglamentaria en entrada.','tipo_edad'=>'peques','categoria'=>'bote'],

            // 🎯 TIRO
            ['nombre'=>'Mecánica del tiro: follow through','descripcion'=>'Trabajo del gesto final del tiro.','tipo_edad'=>'peques','categoria'=>'tiro'],
            ['nombre'=>'Tiro en suspensión','descripcion'=>'Lanzamiento tras salto vertical.','tipo_edad'=>'peques','categoria'=>'tiro'],
            ['nombre'=>'Tiro tras recepción','descripcion'=>'Catch & shoot sin bote.','tipo_edad'=>'peques','categoria'=>'tiro'],
            ['nombre'=>'Tiro tras bote','descripcion'=>'Lanzamiento tras creación con bote.','tipo_edad'=>'peques','categoria'=>'tiro'],
            ['nombre'=>'Larga distancia adaptada','descripcion'=>'Tiro exterior adaptado a fuerza.','tipo_edad'=>'peques','categoria'=>'tiro'],
            ['nombre'=>'Colocación de pies para el tiro','descripcion'=>'Equilibrio y orientación correcta.','tipo_edad'=>'peques','categoria'=>'tiro'],
            ['nombre'=>'El tiro libre perfecto','descripcion'=>'Rutina técnica y mental estable.','tipo_edad'=>'peques','categoria'=>'tiro'],
            ['nombre'=>'Tiro en desequilibrio','descripcion'=>'Finalización tras contacto leve.','tipo_edad'=>'peques','categoria'=>'tiro'],
            ['nombre'=>'Flotadora o bomba','descripcion'=>'Lanzamiento bombeado en penetración.','tipo_edad'=>'peques','categoria'=>'tiro'],
            ['nombre'=>'Gancho y semi-gancho','descripcion'=>'Finalización lateral protegida.','tipo_edad'=>'peques','categoria'=>'tiro'],

            // 🔥 1X1
            ['nombre'=>'1x1 en espacio reducido','descripcion'=>'Trabajo individual en espacio corto.','tipo_edad'=>'peques','categoria'=>'1x1'],
            ['nombre'=>'Defensa individual básica','descripcion'=>'Posición y desplazamientos defensivos.','tipo_edad'=>'peques','categoria'=>'1x1'],
            ['nombre'=>'Fintas de recepción y salida','descripcion'=>'Engaños previos al bote.','tipo_edad'=>'peques','categoria'=>'1x1'],
            ['nombre'=>'Pase creativo básico','descripcion'=>'Pases diferentes y coordinación.','tipo_edad'=>'peques','categoria'=>'1x1'],
            ['nombre'=>'Salir de presión básico','descripcion'=>'Protección + pase seguro.','tipo_edad'=>'peques','categoria'=>'1x1'],
            ['nombre'=>'Atacar los espacios','descripcion'=>'Lectura de huecos libres.','tipo_edad'=>'peques','categoria'=>'1x1'],
            ['nombre'=>'Mantener la ventaja','descripcion'=>'Continuar tras superar defensor.','tipo_edad'=>'peques','categoria'=>'1x1'],
            ['nombre'=>'Juego sin balón','descripcion'=>'Cortes y movimiento ofensivo.','tipo_edad'=>'peques','categoria'=>'1x1'],
            ['nombre'=>'Close out defensivo','descripcion'=>'Salida controlada al tirador.','tipo_edad'=>'peques','categoria'=>'1x1'],
            ['nombre'=>'Box out defensivo','descripcion'=>'Bloqueo de rebote defensivo.','tipo_edad'=>'peques','categoria'=>'1x1'],

            /*
            |--------------------------------------------------------------------------
            | 🔵 CANASTA GRANDE
            |--------------------------------------------------------------------------
            */

            // 🏀 BOTE
            ['nombre'=>'Combinaciones avanzadas de bote','descripcion'=>'Secuencias técnicas complejas.','tipo_edad'=>'mayores','categoria'=>'bote'],
            ['nombre'=>'Drag dribble / Punch drag','descripcion'=>'Bote de arrastre para cambiar ángulo.','tipo_edad'=>'mayores','categoria'=>'bote'],
            ['nombre'=>'In and Out - Látigo','descripcion'=>'Cambio explosivo engañoso.','tipo_edad'=>'mayores','categoria'=>'bote'],
            ['nombre'=>'Hesitation dribble','descripcion'=>'Parada falsa para desequilibrar.','tipo_edad'=>'mayores','categoria'=>'bote'],
            ['nombre'=>'Combinaciones entre piernas y espalda','descripcion'=>'Secuencias avanzadas ofensivas.','tipo_edad'=>'mayores','categoria'=>'bote'],
            ['nombre'=>'Entradas con contacto','descripcion'=>'Finalización absorbiendo contacto.','tipo_edad'=>'mayores','categoria'=>'bote'],
            ['nombre'=>'Finalizaciones tras bote','descripcion'=>'Resolución tras creación individual.','tipo_edad'=>'mayores','categoria'=>'bote'],
            ['nombre'=>'Euro step con contacto','descripcion'=>'Euro step con choque defensivo.','tipo_edad'=>'mayores','categoria'=>'bote'],
            ['nombre'=>'Paso cero avanzado','descripcion'=>'Aplicación técnica avanzada.','tipo_edad'=>'mayores','categoria'=>'bote'],
            ['nombre'=>'Juego de pies en poste bajo','descripcion'=>'Trabajo técnico interior.','tipo_edad'=>'mayores','categoria'=>'bote'],
            ['nombre'=>'Scoop Layup','descripcion'=>'Finalización extendida protegida.','tipo_edad'=>'mayores','categoria'=>'bote'],

            // 🎯 TIRO
            ['nombre'=>'Mecánica avanzada del tiro','descripcion'=>'Perfeccionamiento técnico.','tipo_edad'=>'mayores','categoria'=>'tiro'],
            ['nombre'=>'Tiro en suspensión','descripcion'=>'Lanzamiento bajo presión.','tipo_edad'=>'mayores','categoria'=>'tiro'],
            ['nombre'=>'Tiro tras finta','descripcion'=>'Lanzamiento tras engaño.','tipo_edad'=>'mayores','categoria'=>'tiro'],
            ['nombre'=>'Tiro tras salida de bloqueo','descripcion'=>'Uso ofensivo del bloqueo.','tipo_edad'=>'mayores','categoria'=>'tiro'],
            ['nombre'=>'Secretos del tiro de tres','descripcion'=>'Optimización del triple.','tipo_edad'=>'mayores','categoria'=>'tiro'],
            ['nombre'=>'Tiro en movimiento','descripcion'=>'Recepción dinámica y tiro.','tipo_edad'=>'mayores','categoria'=>'tiro'],
            ['nombre'=>'Tiro bajo stress','descripcion'=>'Lanzamiento bajo fatiga.','tipo_edad'=>'mayores','categoria'=>'tiro'],
            ['nombre'=>'Mejora del tiro libre','descripcion'=>'Rutina mental y técnica estable.','tipo_edad'=>'mayores','categoria'=>'tiro'],
            ['nombre'=>'Step Back y Side Step','descripcion'=>'Creación de espacio lateral.','tipo_edad'=>'mayores','categoria'=>'tiro'],
            ['nombre'=>'Velocidad de tiro','descripcion'=>'Reducción de tiempo de ejecución.','tipo_edad'=>'mayores','categoria'=>'tiro'],

            // 🔥 1X1
            ['nombre'=>'1x1 táctico','descripcion'=>'Lectura avanzada de pies y espacios.','tipo_edad'=>'mayores','categoria'=>'1x1'],
            ['nombre'=>'Defensa avanzada','descripcion'=>'Anticipación y desplazamientos técnicos.','tipo_edad'=>'mayores','categoria'=>'1x1'],
            ['nombre'=>'Recursos 1x1 interior','descripcion'=>'Movimientos de espaldas al aro.','tipo_edad'=>'mayores','categoria'=>'1x1'],
            ['nombre'=>'Pase creativo avanzado','descripcion'=>'Variedad en situaciones complejas.','tipo_edad'=>'mayores','categoria'=>'1x1'],
            ['nombre'=>'Fintas avanzadas','descripcion'=>'Engaños técnicos ofensivos.','tipo_edad'=>'mayores','categoria'=>'1x1'],
            ['nombre'=>'Paso cero en 1x1','descripcion'=>'Aplicación en desborde ofensivo.','tipo_edad'=>'mayores','categoria'=>'1x1'],
            ['nombre'=>'Ataque bloqueo directo','descripcion'=>'Lectura de defensas en P&R.','tipo_edad'=>'mayores','categoria'=>'1x1'],
            ['nombre'=>'Salir de presión avanzado','descripcion'=>'Soluciones ante presión intensa.','tipo_edad'=>'mayores','categoria'=>'1x1'],
            ['nombre'=>'Movimiento sin balón avanzado','descripcion'=>'Sincronización ofensiva colectiva.','tipo_edad'=>'mayores','categoria'=>'1x1'],
            ['nombre'=>'Mantener superioridades','descripcion'=>'Gestión tras generar ventaja.','tipo_edad'=>'mayores','categoria'=>'1x1'],
        ];

        foreach ($actividades as &$actividad) {
            $actividad['edad_min'] = null;
            $actividad['edad_max'] = null;
            $actividad['max_participantes'] = null;
            $actividad['activa'] = true;
            $actividad['created_at'] = now();
            $actividad['updated_at'] = now();
        }

        DB::table('actividades')->insert($actividades);
    }
}
