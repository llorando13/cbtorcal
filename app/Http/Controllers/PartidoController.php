<?php

namespace App\Http\Controllers;

use App\Models\Partido;
use Illuminate\Http\Request;

class PartidoController extends Controller
{
    public function index($id){
        $partido = Partido::find($id);

        return view('partidos.detalles',compact('partido'));
    }

    public function listar($equipo){
        $partidos = Partido::where('local',$equipo)->orWhere('visitante',$equipo)->get();

        return view('partidos.lista',compact('partidos'));
    }
}
