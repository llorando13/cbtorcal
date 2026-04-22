<?php

namespace App\Http\Controllers;

use App\Models\Jugador;
use App\Models\JugadorHabilidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HabilidadesController extends Controller
{
    public function index($equipo)
    {

        $query = JugadorHabilidad::whereHas('jugador', function ($query) use ($equipo) {
            $query->where('equipo_id', $equipo);
        });

        $jugadores = $query->paginate(8);

        return view('habilidades', compact('jugadores'));
    }

    public function actualizar(Request $request, $id)
    {
        $equipo = Auth::user()->equipo;
        $jugador = JugadorHabilidad::find($id);
        $jugador->Entrada_izquierda = $request->input('txtEI');
        $jugador->Entrada_derecha = $request->input('txtED');
        $jugador->Tiro_en_estatico = $request->input('txtTE');
        $jugador->Manejo = $request->input('txtManejo');
        $jugador->Fisico = $request->input('txtFisico');
        $jugador->Pase = $request->input('txtPase');
        $jugador->Toma_desicion = $request->input('txtTD');
        $jugador->Defensa = $request->input('txtDefensa');

        $notaMedia = (
            $jugador->Entrada_izquierda +
            $jugador->Entrada_derecha +
            $jugador->Tiro_en_estatico +
            $jugador->Manejo +
            $jugador->Fisico +
            $jugador->Pase +
            $jugador->Toma_desicion +
            $jugador->Defensa
        ) / 8;

        $jugador->Nota_Media = $notaMedia;
        $jugador->save();

        return back()->with('status', 'Jugador editado correctamente');
    }
}
