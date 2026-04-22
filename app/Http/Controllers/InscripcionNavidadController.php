<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InscripcionNavidad;
use Illuminate\Support\Facades\Mail;
use App\Mail\InscripcionNavidadConfirmacion;

class InscripcionNavidadController extends Controller
{
    public function index(){
        return view('campus.navidad');
    }
    
    public function guardar(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'nombre_apellidos_jugador' => 'required|string|max:100',
            'dni_jugador' => 'required|string|max:12|unique:inscripciones_navidad,dni_jugador',
            'fecha_nacimiento' => 'required|date',
            'nombre_responsable' => 'required|string|max:100',
            'telefono_contacto' => 'required|string|max:15',
            'turnos' => 'required|in:turno_1,turno_2,ambos',
        ]);

        // Calcular ingreso automáticamente
        $ingreso = $request->turnos === 'ambos' ? 100 : 60;

        $inscripcion = InscripcionNavidad::create([
            ...$request->all(),
            'ingreso' => $ingreso,
        ]);
        Mail::to($request->email)->send(new InscripcionNavidadConfirmacion($inscripcion));

        return redirect()->back()->with('success', '¡Inscripción realizada correctamente!');
    }
}

