<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Actividad;
use App\Models\InscripcionSB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ConfirmacionInscripcionSB;
use Carbon\Carbon;

class InscripcionSBController extends Controller
{
    public function seleccionarEdad()
    {
        return view('campus.semana_blanca_edad');
    }

    public function index(Request $request)
    {
        if (!$request->filled('fecha_nacimiento')) {
            return redirect()->route('campus-sb-edad');
        }

        $fechaNacimiento = $request->fecha_nacimiento;
        $edad = Carbon::parse($fechaNacimiento)->age;
        $tipoEdad = $edad >= 12 ? 'mayores' : 'peques';

        $actividades = Actividad::where('activa', true)
            ->where('tipo_edad', $tipoEdad)
            ->orderBy('categoria')
            ->get()
            ->groupBy('categoria');

        return view('campus.semana_blanca', compact(
            'actividades',
            'fechaNacimiento',
            'edad',
            'tipoEdad'
        ));
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'nombre_apellidos_jugador' => 'required|string|max:100',
            'dni_jugador' => 'required|string|max:12|unique:inscripciones_sb,dni_jugador',
            'fecha_nacimiento' => 'required|date',
            'nombre_responsable' => 'required|string|max:100',
            'telefono_contacto' => 'required|string|max:15',
            'actividades' => 'required|array',
            'actividades.*' => 'exists:actividades,id',
        ]);
    
        $edad = Carbon::parse($request->fecha_nacimiento)->age;
        $tipoEdad = $edad >= 12 ? 'mayores' : 'peques';
    
        $actividadesSeleccionadas = Actividad::whereIn('id', $request->actividades)
            ->where('tipo_edad', $tipoEdad)
            ->get()
            ->groupBy('categoria');
    
        // Obtener todas las categorías
        $categoriasTodas = Actividad::where('tipo_edad', $tipoEdad)
            ->where('activa', true)
            ->distinct()
            ->pluck('categoria');
    
        $erroresActividades = [];
    
        foreach ($categoriasTodas as $categoria) {
            $count = $actividadesSeleccionadas->has($categoria) ? $actividadesSeleccionadas[$categoria]->count() : 0;
            if ($count < 5) {
                $erroresActividades[] = "Debes seleccionar al menos 5 actividades de la categoría '$categoria'.";
            }
        }
    
        if (!empty($erroresActividades)) {
            return back()->withInput()->withErrors($erroresActividades);
        }
    
        $inscripcion = InscripcionSB::create([
            ...$request->except('actividades'),
            'ingreso' => 100,
        ]);
    
        $inscripcion->actividades()->attach($request->actividades);
        
        Mail::to($inscripcion->email)->send(new ConfirmacionInscripcionSB($inscripcion));
    
        return redirect()->back()->with('success', '¡Inscripción realizada correctamente!');
    }

}
