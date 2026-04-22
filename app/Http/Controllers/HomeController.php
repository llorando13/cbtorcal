<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use App\Models\Horario;
use App\Models\Img;


class HomeController extends Controller
{
    
     public function mantenimiento(){
        return view('mantenimiento');
    }

    public function index(){
        $equipos = Equipo::where('tipo', 1)
            ->whereNotIn('id', [3, 13])
            ->orderBy('id','asc')
            ->get();

        $horarios = Horario::all();
        $imagenes = Img::where('activa',1)->get();

        return view('welcome', compact('equipos','horarios','imagenes'));
    }

    public function verEquipo($id)
{
    $equipos = Equipo::where('tipo', 1)->get();
    $equipoSeleccionado = Equipo::findOrFail($id);
    $horarios = Horario::where('equipo_id', $id)->get();
    $imagenes = Img::where('activa', 1)->get();

    return view('welcome', compact('equipos', 'equipoSeleccionado', 'horarios', 'imagenes'));
}

}
