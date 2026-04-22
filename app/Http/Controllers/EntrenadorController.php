<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\User;
use App\Models\CoachRecommendation;
use DragonCode\Contracts\Cashier\Auth\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntrenadorController extends Controller
{


    public function index()
    {
        if(auth()->user()->rol != 'entrenador'){
            return back()->with('mensaje',"No tienes permiso para acceder, no eres un entrenador");
        }
    
        $user = auth()->user();
        $equipoSeleccionado = $user->equipo_id;
    
        // Familiares del equipo
        $familiaresDelEquipo = Contacto::whereHas('user', function ($query) use ($equipoSeleccionado) {
            $query->where('equipo_id', $equipoSeleccionado)->where('rol', 'familiar');
        })->take(6)->get();
    
        // Recomendaciones generales y del equipo
        $recomendaciones = CoachRecommendation::whereNull('visible_to_team_id')
            ->orWhere('visible_to_team_id', $equipoSeleccionado)
            ->orderBy('published_at', 'desc')
            ->get();
    
        return view('entrenador', compact('familiaresDelEquipo', 'recomendaciones'));
    }



    

    public function indexRecomendaciones()
    {
        $user = auth()->user();
        

        // Mostrar solo las recomendaciones generales o las dirigidas al equipo del entrenador
        $recomendaciones = CoachRecommendation::whereNull('visible_to_team_id')
            ->orWhere('visible_to_team_id', $user->equipo_id)
            ->orderBy('published_at', 'desc')
            ->get();

        return view('entrenador.recomendaciones', compact('recomendaciones'));
    }




    public function show($id)
    {
        $contactoSeleccionado = Contacto::where('user_id',$id)->first();




        if (!$contactoSeleccionado) {
            return redirect()->route('entrenador.index',['equipo',$contactoSeleccionado->equipo_id])->with('error', 'Contacto no encontrado');
        }

        $contactos = User::take(8)->get();
        return view('contactos.contacto', compact('contactos', 'contactoSeleccionado'));
    }
}

