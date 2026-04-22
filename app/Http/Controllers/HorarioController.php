<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Horario;

class HorarioController extends Controller
{
    public function getHorarios($id)
    {
        $horarios = Horario::where('equipo_id', $id)->get();
        return response()->json($horarios);
    }
}

