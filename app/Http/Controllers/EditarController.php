<?php

namespace App\Http\Controllers;

use App\Models\JugadorHabilidad;
use Illuminate\Http\Request;

class EditarController extends Controller
{
    public function index($id){
        $jugador = JugadorHabilidad::find($id);

        return view('editar',compact('jugador'));
    }

    public function actualizar(Request $request,$id){
        $jugador = JugadorHabilidad::find($id);
        $jugador->Entrada_izquierda = $request->input('txtEI');
        $jugador->Entrada_derecha = $request->input('Ed');
        $jugador->Tiro_en_estatico = $request->input('TE');
        $jugador->Manejo = $request->input('Manejo');
        $jugador->Fisico = $request->input('Fisico');
        $jugador->Pase = $request->input('Pase');
        $jugador->Toma_desicion = $request->input('TD');
        $jugador->Defensa = $request->input('Defensa');
        $jugador->save();
        return redirect()->route('habilidades');
    }

}
