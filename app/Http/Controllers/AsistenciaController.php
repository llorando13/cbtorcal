<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AsistenciaController extends Controller
{
    public function index($equipo, $mes)
    {
        // Filtramos las asistencias del mes indicado (solo martes, jueves y viernes)
        $query = Asistencia::whereRaw('LOWER(mes) = ?', [strtolower($mes)])
            ->whereHas('jugador', function ($q) use ($equipo) {
                $q->where('equipo_id', $equipo);
            })
            ->whereIn(DB::raw('DAYOFWEEK(fecha)'), [3, 5, 6])
            ->orderBy('fecha', 'asc');
    
        $asistencias = $query->get();
    
        // Agrupar por fecha
        $asistenciasPorDia = $asistencias->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item->fecha)->format('Y-m-d');
        });
    
        return view('asistencia', compact('asistenciasPorDia', 'mes'));
    }


    /**
     * Guardar actualizaciones.
     * - Si se envía 'asistencias' => se asume actualización masiva.
     * - Si se recibe $id => actualización individual (form viejo).
     *
     * Rutas sugeridas:
     * Route::post('/asistencia/actualizar/{id?}', [AsistenciaController::class, 'guardar'])
     *      ->name('actualizar-asistencia');
     */
    public function guardar(Request $request, $id = null)
    {
        // Si viene la clave 'asistencias': actualización masiva
        if ($request->has('asistencias')) {
            $payload = $request->input('asistencias', []);

            // Validación básica: cada entrada debe tener asistidos y comportamiento
            // Puedes ampliar validaciones según necesites
            DB::transaction(function () use ($payload) {
                foreach ($payload as $asistenciaId => $datos) {
                    // Normalizar valores
                    $asistidos = isset($datos['asistidos']) ? intval($datos['asistidos']) : 0;
                    $comportamiento = $datos['comportamiento'] ?? 'Regular';

                    Asistencia::where('id', $asistenciaId)->update([
                        'asistidos' => $asistidos,
                        'comportamiento' => $comportamiento,
                    ]);
                }
            });

            return back()->with('success', 'Asistencias actualizadas correctamente.');
        }

        // Si llega un id: actualización individual (mantengo tu validación original)
        if ($id) {
            $request->validate([
                'asistidos' => ['required', 'numeric', 'max:10', 'min:0'],
                'comportamiento' => ['nullable', 'string'],
            ]);

            $asistencia = Asistencia::findOrFail($id);
            $asistencia->asistidos = $request->input('asistidos');
            $asistencia->comportamiento = $request->input('comportamiento', $asistencia->comportamiento);
            $asistencia->save();

            return back()->with('success', 'Asistencia actualizada.');
        }

        // Si no hay datos válidos
        return back()->with('error', 'No se han enviado datos para actualizar.');
    }
}
