<?php

namespace App\Http\Controllers;

use App\Models\ArchivosPedir;
use App\Models\Equipo;
use App\Models\Player;
use App\Models\Clasificacion;
use App\Models\Horario;
use App\Models\Partido;
use Illuminate\Http\Request;

class FamiliarController extends Controller
{
    public function index($equipo){


        $e = Equipo::where('id',$equipo)->first();

        // dd($e);
        if (!auth()->user()->hasRole('familiar')) {
            return back()->with('mensaje', "No tienes permiso para acceder, no eres un familiar");
        }

        $partidos = Partido::where('local',$equipo)->orWhere('visitante',$equipo)->get()->take(8);
        $horarios = Horario::where('equipo_id',$equipo)->get();
        $clasificacion = Clasificacion::where('categoria',$e->categoria)->orderBy('puntos','desc')->get();
        $convocados = Player::where('equipo_id', $equipo)->get();
        // dd($convocados);

        $archivoslistado = ArchivosPedir::get()->take(8);

        return view('familiar',compact('partidos','horarios','clasificacion','convocados','archivoslistado'));
    }
}
