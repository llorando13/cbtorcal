<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Jugador;
use App\Models\Convocatoria;
use App\Models\JugadorHabilidad;
use App\Models\Player;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function mostrarVista($equipo)
    {
        $jugadores = Jugador::where('equipo_id', $equipo)->get();
        return view('convocatoria.editar', compact('jugadores'));
    }

    public function guardarConvocatoria(Request $request)
    {


        $user = Auth::user();
        $jugadoresSeleccionados = $request->input('jugadores');

        if ($jugadoresSeleccionados === null || count($jugadoresSeleccionados) < 5) {
            return redirect()->back()->with('error', 'Debes seleccionar al menos 5 jugadores.');
        }

        Player::truncate();

        foreach ($jugadoresSeleccionados as $jugadorId) {
            $jugador = Jugador::find($jugadorId);
            $convocatoria = new Player();
            $convocatoria->datos = $jugadorId;
            $convocatoria->nombre = $jugador->nombre;
            // $convocatoria->dorsal = $jugador->dorsal;
            $convocatoria->equipo_id = $jugador->equipo_id;
            $convocatoria->save();
        }
        return redirect()->route('entrenador.index', ['equipo', $user->equipo])->with('status', "Convocatoria realizada correctamente");
    }
}
