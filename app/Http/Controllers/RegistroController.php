<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Equipo;
use App\Models\User;
use App\Models\Jugador;
use App\Models\UsersPlayer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ConfirmacionRegistro;




class RegistroController extends Controller
{
    public function index()
    {
        $equipos = Equipo::all();
        return view('login.registro', compact('equipos'));
    }

    public function store(Request $request)
{
    
    try{
        // Validar la entrada del formulario
    $validator = $request->validate([
        'nameNino' => ['required', 'string', 'max:255'],
        'apsNino' => ['required'],
        'dninino' => ['required'],
        'sexo' => ['required'],
        'fechaDeNacimiento' => ['required'],
        'domicilio' => ['required'],
        'codigoPostal' => ['required'],
        'provincia' => ['required'],
        'emailComunicaciones' => ['required'],
        'movil' => ['required'],
        'centroProcedencia' => ['required'],
        'cdProcedencia' => ['required'],
        'name' => ['required'],
        'email' => ['required'],
        // 'password' => ['required'],
        'dni' => ['required'],
        // 'responsabilidad' => ['required'],
        // 'proteccionDatosRedes' => ['required'],
        // 'proteccionDatosTablon' => ['required'],
        // 'proteccionDatosMaterial' => ['required'],
        // 'proteccionDatosEntidades' => ['required'],
        // 'proteccionDatosMedios' => ['required'],
        'consentimientoPago' => ['required'],
        'iban' => ['required','min:9'],
        // 'dorsal' => ['required'],
    ]);
    
  


    // // Comprobar si es entrenador y si el equipo ya tiene uno
    // if ($request->input('rol') === 'entrenador') {
    //     $entrenadorEquipo = User::where('equipo_id', $request->input('equipo'))
    //         ->where('rol', 'entrenador')
    //         ->first();

    //     if ($entrenadorEquipo) {
    //         return redirect()->back()->withErrors(['equipo' => 'Este equipo ya ha sido seleccionado por otro entrenador'])
    //                                 ->with('error', 'Registro incompleto debido a que el equipo ya tiene un entrenador asignado.');
    //     }
    // }
    
    
    $user = User::where('email', $request->input('email'))
    ->orWhere('dni', $request->input('dni'))
    ->first();
    //  dd($user);

    
         if(!$user){
            $usuario = new User();
            $usuario->name = $request->input('name');
            $usuario->email = $request->input('email');
            $usuario->password = Hash::make(Str::random(10));
            $usuario->domicilio = $request->input('domicilio');
            $usuario->localidad = $request->input('localidad');
            $usuario->provincia = $request->input('provincia');
            $usuario->codigoPostal = $request->input('codigoPostal');
            $usuario->emailComunicaciones = $request->emailComunicaciones;
            $usuario->fijo = $request->input('fijo');
            $usuario->movil = $request->input('movil');
            $usuario->dni = $request->input('dni');
            $usuario->responsabilidad = $request->boolean('responsabilidad') ? 1 : 0;
            // $usuario->proteccionDatosRedes = $request->input('proteccionDatosRedes') ? 1 : 0;
            // $usuario->proteccionDatosTablon = $request->input('proteccionDatosTablon') ? 1 : 0;
            // $usuario->proteccionDatosMaterial = $request->input('proteccionDatosMaterial') ? 1 : 0;
            // $usuario->proteccionDatosEntidades = $request->input('proteccionDatosEntidades') ? 1 : 0;
            // $usuario->proteccionDatosMedios = $request->input('proteccionDatosMedios') ? 1 : 0;
            $usuario->consentimientoPago = $request->input('consentimientoPago') ? 1 : 0;
            $usuario->hijoMayor = $request->input('hijoMayor') ? 1 : 0;
            $usuario->nameHijoMayor = $request->input('nameHijoMayor');
            $usuario->titularCuenta = $request->input('titularCuenta');
            $usuario->iban = $request->input('iban');
        

                do {
                $randomSerie = 'USR' . str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            } while (User::where('nSerie', $randomSerie)->exists());
        
            $usuario->nSerie = $randomSerie;


            
            $fechaNacimiento = $request->input('fechaDeNacimiento'); // formato Y-m-d
            $sexo = strtolower($request->input('sexo')); // "masculino" o "femenino"
            
            $fechaNacimiento = \Carbon\Carbon::parse($fechaNacimiento);
            $edad = $fechaNacimiento->diffInYears(\Carbon\Carbon::create(null, 12, 31));

            
            

            // Determinar categoría según edad
            if ($edad >= 3 && $edad < 6) {
                $categoria = 'baby';
            } elseif ($edad >= 6 && $edad <= 7) {
                $categoria = 'premini1';
            } elseif ($edad > 7 && $edad <= 8) {
                $categoria = 'premini2';
            } elseif ($edad > 8 && $edad <= 9) {
                $categoria = 'mini1';
            } elseif ($edad > 9 && $edad <= 11) {
                $categoria = 'mini2';
            } elseif ($edad > 11 && $edad <= 13) {
                $categoria = 'infantil';
            } elseif ($edad > 13 && $edad <= 15) {
                $categoria = 'cadete';
            } elseif ($edad > 15 && $edad < 18) {
                $categoria = 'junior';
            } else {
                $categoria = 'senior'; // o alguna por defecto
            }
            
            // Categorías mixtas que no se concatenan con sexo
            $categoriasMixtas = ['baby', 'premini1', 'premini2', 'mini1', 'mini2'];
            
            // Si la categoría NO es mixta, concatena sexo
            if (!in_array($categoria, $categoriasMixtas)) {
                $categoriaFinal = $categoria . $sexo;
            } else {
                $categoriaFinal = $categoria;
            }
            
            // Buscar equipo que coincida
            $equipo = Equipo::where('categoria', $categoriaFinal)->first();
            
            if (!$equipo) {
                return back()->withErrors(['equipo' => 'No se ha encontrado un equipo para esa edad y sexo']);
            }

            

            $usuario->equipo_id = $equipo->id;
       
            $usuario->assignRole('familiar');

            // dd($usuario);
            // Guardar el usuario (familiar o entrenador)
            $usuario->save();
           
         }
         
         
       
    // Controlamos de esta manera que los jugadores no se registren repetidos
    $pj = Jugador::where('apellidos', $request->input('apsNino'))
                 ->where('nombre', $request->input('nameNino'))
                 ->first();


//Seguir por aqui rellenando campos nuevos de inscripcion
    if (!$pj) {
        $player = new Jugador();
        $player->nombre = $request->input('nameNino');
        $player->apellidos = $request->input('apsNino');
        $player->dni = $request->input('dninino');
        $player->sexo = $request->input('sexo');
        $player->fechaNacimiento = $request->input('fechaDeNacimiento');
        $player->centroProcedencia = $request->input('centroProcedencia');
        $player->cdProcedencia = $request->input('cdProcedencia');
        // $player->tallaPantalon = $request->input('tallaPantalon');
        // $player->tallaCamiseta = $request->input('tallaCamiseta');
        // $player->dorsal = $request->input('dorsal');
        // $player->nameCamiseta = $request->input('nameCamiseta');
        $player->tallaSudadera = $request->input('tallaSudadera');
        $fechaNacimiento = $request->input('fechaDeNacimiento'); // formato Y-m-d
            $sexo = strtolower($request->input('sexo')); // "masculino" o "femenino"
            
            // Calcular edad
            $fechaNacimiento = \Carbon\Carbon::parse($fechaNacimiento);
            $edad = $fechaNacimiento->diffInYears(\Carbon\Carbon::create(null, 12, 31));
            
            
            // Determinar categoría según edad
            if ($edad >= 3 && $edad < 6) {
                $categoria = 'baby';
            } elseif ($edad >= 6 && $edad <= 7) {
                $categoria = 'premini1';
            } elseif ($edad > 7 && $edad <= 8) {
                $categoria = 'premini2';
            } elseif ($edad > 8 && $edad <= 9) {
                $categoria = 'mini1';
            } elseif ($edad > 9 && $edad <= 11) {
                $categoria = 'mini2';
            } elseif ($edad > 11 && $edad <= 13) {
                $categoria = 'infantil';
            } elseif ($edad > 13 && $edad <= 15) {
                $categoria = 'cadete';
            } elseif ($edad > 15 && $edad < 18) {
                $categoria = 'junior';
            } else {
                $categoria = 'senior'; // o alguna por defecto
            }
            
            // Categorías mixtas que no se concatenan con sexo
            $categoriasMixtas = ['baby', 'premini1', 'premini2', 'mini1', 'mini2'];
            
            // Si la categoría NO es mixta, concatena sexo
            if (!in_array($categoria, $categoriasMixtas)) {
                $categoriaFinal = $categoria . $sexo;
            } else {
                $categoriaFinal = $categoria;
            }
            
            // Buscar equipo que coincida
            $equipo = Equipo::where('categoria', $categoriaFinal)->first();
            
            if (!$equipo) {
                return back()->withErrors(['equipo' => 'No se ha encontrado un equipo para esa edad y sexo']);
            }



            

            $player->equipo_id = $equipo->id;
            $player->save();
    }

    // Buscar al jugador y al usuario en la base de datos
$player = Jugador::where('apellidos', $request->input('apsNino'))
                 ->where('nombre', $request->input('nameNino'))
                 ->first();

$user = User::where('email', $request->input('email'))
            ->orWhere('dni', $request->input('dni'))
            ->first();

if ($player && $user) {
    // Verificar si ya existe la relación
    $existingRelation = UsersPlayer::where('jugadorId', $player->id)
                                   ->where('userId', $user->id)
                                   ->first();

    if (!$existingRelation) {
        // Crear solo si no existe
        $userPlayer = new UsersPlayer();
        $userPlayer->jugadorId = $player->id;
        $userPlayer->userId = $user->id;
        $userPlayer->equipoId = $player->equipo_id;
        $userPlayer->save();
    } else {
        // Ya existe la relación
        return redirect()->back()->with('info', 'Este jugador ha sido ya creado anteriormente');
    }
} else {
    // Error al encontrar el jugador o el usuario
    return redirect()->back()->with('error', 'No se pudo crear la relación. Verifica los datos ingresados.');
}



    
         
         
         

    /*Si el rol es "familiar", crear la relación con el entrenador como contacto
    if ($request->input('rol') === 'familiar') {
        $entrenador = User::where('equipo_id', $request->input('equipo'))
                          ->where('rol', 'entrenador')
                          ->first();

        if ($entrenador) {
            // Crear el contacto asociado entre el familiar y el entrenador
            $contacto = new Contacto();
            $contacto->nombre = $request->input('nombre');
            $contacto->telefono = $request->input('telefono');
            $contacto->correo = $request->input('email');
            $contacto->entrenador_id = $entrenador->id;
            $contacto->user_id = $usuario->id;
            $contacto->save();
        }
    }*/
    
    $usuario = User::where('email', $request->input('email'))
            ->orWhere('dni', $request->input('dni'))
            ->first();

if (!$usuario) {
    return response()->json(['error' => 'Usuario no encontrado'], 404);
}

$jugadores = $usuario->jugadores()->get();

Mail::to($usuario->email)->send(new ConfirmacionRegistro($usuario, $jugadores));


    

    // Redirigir a la página de inicio de sesión con un mensaje de éxito
    return redirect()->route('inicio')->with('status', 'Se ha registrado correctamente');
    }catch (\Exception $e) {
        // Puedes registrar el error en el log para depuración
        dd($e->getMessage());
        // Opcional: devolver un mensaje amigable al usuario
        return redirect()->back()
                         ->withInput()
                         ->with('error', 'Ha ocurrido un error al procesar el registro. Por favor, inténtalo nuevamente.');
    }
    
    
    
}


}
