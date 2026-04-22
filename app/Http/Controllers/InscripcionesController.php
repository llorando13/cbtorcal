<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jugador;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Mail\ConfirmacionPedidoRopa;
use App\Mail\ConfirmacionMatriculaMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Inscripcion;
use Illuminate\Support\Facades\Hash;

class InscripcionesController extends Controller
{
    private function generarNumeroSerie()
{
    do {
        $nSerie = 'USR' . str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    } while (User::where('nSerie', $nSerie)->exists());

    return $nSerie;
}

    
    
        public function validarNSerie()
        {
            return view('inscripciones.validar_nserie');
        }
        
        public function procesarNSerie(Request $request)
        {
            $request->validate([
                'nSerie' => 'required|string'
            ]);
        
            $user = User::where('nSerie', $request->nSerie)->first();
        
            if (!$user) {
                return redirect()->back()->withErrors(['nSerie' => 'Número de serie no encontrado.']);
            }
        
            $jugadores = $user->jugadores; // Asume relación: User hasMany Players
        
            if ($jugadores->count() === 0) {
                return redirect()->back()->withErrors(['nSerie' => 'Este usuario no tiene jugadores asociados.']);
            }
        
           if ($jugadores->count() === 1) {
                return redirect()->route('jugadors.create.ins', [
                    'user' => $user->id,
                    'player' => $jugadores->first()->id
                ]);
            }

        
            // Si hay más de uno, mostrar selección
            return view('inscripciones.seleccionar_hijo', [
                'jugadores' => $jugadores,
                'user_id' => $user->id
            ]);
        }
    
        
        public function enviar(Request $request)
        {
            $request->validate([
                'email' => 'required|email'
            ]);
    
            $user = User::where('email', $request->email)->first();
    
            if (!$user) {
                return back()->with('error', 'No se ha encontrado ningún usuario con ese email.');
            }
    
            // Enviar el correo
            Mail::raw("Hola {$user->name}, tu número de serie es: {$user->nSerie}", function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Recuperación de número de serie');
            });
    
            return back()->with('success', 'El número de serie ha sido enviado a tu correo.');
        }
        
        
       public function create(Request $request)
        {
            $user = User::findOrFail($request->user);
            $jugador = $user->jugadores()->findOrFail($request->player);
           
            return view('inscripciones.inscripcion', compact('user', 'jugador'));
        }
                
        public function createNueva()
        {
            // Simplemente mostramos el formulario vacío
            return view('inscripciones.inscripcion');
        }


public function store(Request $request)
{
    // Validación base
    $rules = [
        'tallaCamiseta' => [
            'required_if:camisetaLocal,1',
            'required_if:camisetaVisitante,1',
            'required_if:cubre,1',
            'nullable',
            'string',
            'max:20'
        ],
        'tallaPantalon' => [
            'required_if:pantalon,1',
            'nullable',
            'string',
            'max:20'
        ],
        'dorsal' => 'nullable|integer',
        'nameCamiseta' => 'nullable|string|max:50',
        'camisetaLocal' => 'nullable|boolean',
        'camisetaVisitante' => 'nullable|boolean',
        'cubre' => 'nullable|boolean',
        'pantalon' => 'nullable|boolean',
    ];

    // Si viene con user/jugador existente
    if ($request->has('user_id') && $request->has('jugador_id')) {
        $rules['user_id'] = 'required|exists:users,id';
        $rules['jugador_id'] = 'required|exists:jugadors,id';
    }

    $request->validate($rules);

    // 🔹 Caso 1: EXISTENTE
    if ($request->has('user_id') && $request->has('jugador_id')) {
        $user = User::findOrFail($request->user_id);
        $jugador = Jugador::findOrFail($request->jugador_id);
    }
    // 🔹 Caso 2: NUEVO
    else {
        $user = User::create([
            'name' => $request->name, 
            'email' => $request->email,
            'password' => Hash::make($request->password ?? 'temporal123'),
            'nSerie' => $this->generarNumeroSerie(), // o tu lógica de serie
        ]);

        $jugador = $user->jugadores()->create([
            'nombre' => $request->nameNino,
            'apellidos' => $request->apsNino,
            'sexo' => $request->sexo,
            'fechaNacimiento' => $request->fechaDeNacimiento,
            'centroProcedencia' => $request->centroProcedencia,
            'cdProcedencia' => $request->cdProcedencia,
            'tallaCamiseta' => $request->tallaCamiseta,
            'tallaPantalon' => $request->tallaPantalon,
            'dorsal' => $request->dorsal,
            'nameCamiseta' => strtoupper($request->nameCamiseta),
        ]);
    }

    // Ahora sí la inscripción siempre tiene user_id y jugador_id
    $inscripcion = Inscripcion::updateOrCreate(
        [
            'dni_tutor' => $request->dni,
            'jugador_id' => $jugador->id,
        ],
        [
            'nombre_tutor' => $request->name,
            'email_tutor' => $request->email,
            'domicilio_tutor' => $request->domicilio,
            'localidad_tutor' => $request->localidad,
            'codigoPostal_tutor' => $request->codigoPostal,
            'provincia_tutor' => $request->provincia,
            'emailComunicaciones_tutor' => $request->emailComunicaciones,
            'fijo_tutor' => $request->fijo,
            'movil_tutor' => $request->movil,
            'responsabilidad' => $request->has('responsabilidad') ? 1 : 0,
            'proteccionDatosRedes' => $request->has('proteccionDatosRedes') ? 1 : 0,
            'proteccionDatosTablon' => $request->has('proteccionDatosTablon') ? 1 : 0,
            'proteccionDatosMaterial' => $request->has('proteccionDatosMaterial') ? 1 : 0,
            'proteccionDatosEntidades' => $request->has('proteccionDatosEntidades') ? 1 : 0,
            'proteccionDatosMedios' => $request->has('proteccionDatosMedios') ? 1 : 0,
            'consentimientoPago' => $request->has('consentimientoPago') ? 1 : 0,
            'hijoMayor' => $request->has('hijoMayor') ? 1 : 0,
            'nameHijoMayor' => $request->nameHijoMayor,
            'titularCuenta' => $request->titularCuenta,
            'iban' => $request->iban,
            'nSerie' => $user->nSerie,

            // Datos jugador
            'nombre_jugador' => $request->nameNino,
            'apellidos_jugador' => $request->apsNino,
            'dninino' => $request->dninino,
            'foto_jugador' => $request->foto_jugador,
            'sexo_jugador' => $request->sexo,
            'fechaNacimiento_jugador' => $request->fechaDeNacimiento,
            'centroProcedencia' => $request->centroProcedencia,
            'cdProcedencia' => $request->cdProcedencia,
            'tallaCamiseta' => $request->tallaCamiseta,
            'tallaPantalon' => $request->tallaPantalon,
            'dorsal' => $request->dorsal,
            'nameCamiseta' => strtoupper($request->nameCamiseta),
            'user_id' => $user->id,
        ]
    );

    if ($inscripcion->email_tutor) {
        Mail::to($inscripcion->email_tutor)
            ->send(new ConfirmacionMatriculaMail($inscripcion));
    }

    return redirect()->route('jugadors.validar.ins')
        ->with('success', 'Inscripción guardada correctamente.');
}



    
  
}
