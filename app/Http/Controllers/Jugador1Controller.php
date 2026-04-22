<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use function Ramsey\Uuid\v1;

class Jugador1Controller extends Controller
{
    public function index(){
        return view('jugadores.jugador');
    }

    public function create(){
        return view('jugadores.create');
    }
}
