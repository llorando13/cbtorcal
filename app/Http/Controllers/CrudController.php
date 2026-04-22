<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Entrenamiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CrudController extends Controller
{


    public function index()
    {

        if (!auth()->check()) {
            return view('login.login')->with("No estas logeado");
        }
        $ent = Entrenamiento::all();
        return view('crud', ['datos' => $ent]);
    }

    public function propio($creador)
    {
        $usuario = User::find($creador);
        $datos = $usuario->entrenamientos;
        return view('crud', compact('datos'));
    }
}
