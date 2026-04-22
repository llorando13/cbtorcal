<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Equipo;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Contacto;
use App\Models\Documento;
use App\Models\Jugador;
use App\Models\Horario;
use App\Models\JugadorHabilidad;
use App\Models\Partido;
use App\Models\Post;
use App\Models\Img;
use App\Models\Mejora;
use App\Models\Asistencia;
use App\Models\CoachRecommendation;
use App\Models\Inscripcion;
use App\Models\Order;
use App\Models\Product;
use App\Models\Size;
use App\Models\InscripcionNavidad;
use App\Models\InscripcionSB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{

    //Mostrar vistas de inicio

    //Inicio
    public function index()
    {

        //dd(auth()->user()->hasRole('angel'));
        $usuarios = User::all()->count();
        $entrenadores = User::where('rol', 'entrenador')->count();
        $familiares = User::where('rol', 'familiar')->count();
        $color = 'text-green';
        // dd(Auth::user()->getRoleNames());

        return view('admin.inicio', compact('usuarios', 'entrenadores', 'familiares', 'color'));
    }

    public function users(Request $request)
{
    $search = trim($request->input('search', ''));

    $query = User::query();

    if ($search !== '') {
        // Si el término es un año (ej. 2015)
        if (preg_match('/^\d{4}$/', $search)) {
            $query->whereYear('created_at', $search);
        } else {
            // Búsqueda por texto en los campos más relevantes
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }
    }

    $users = $query->paginate(6)->appends($request->except('page'));
    $equipos = Equipo::all();

    return view('admin.users.users', compact('users', 'equipos'));
}


    //Jugadores


public function jugadores(Request $request)
{
    $search = trim($request->input('search', ''));
    $query = Jugador::query();

    if ($search !== '') {
        // si el término es solo un año (ej. 2015)
        if (preg_match('/^\d{4}$/', $search)) {
            $query->whereYear('fechaNacimiento', $search);

        } else {
            // búsqueda normal por texto
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%$search%")
                  ->orWhere('apellidos', 'like', "%$search%")
                  ->orWhere('dorsal', 'like', "%$search%")
                  ->orWhere('fechaNacimiento', 'like', "%$search%")
                  ->orWhereHas('equipo', function ($q2) use ($search) {
                      $q2->where('nombre_equipo', 'like', "%$search%");
                  });
            });
        }
    }

    $jugadores = $query->paginate(6)->appends($request->except('page'));

    return view('admin.jugadores.jugadores', compact('jugadores'));
}



public function inscripciones(Request $request)
{
    $search = $request->input('search');

    $query = Inscripcion::query();

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where(DB::raw("CONCAT(nombre_tutor, ' ', '')"), 'like', "%$search%")
              ->orWhere(DB::raw("CONCAT(nombre_tutor, ' ', '')"), 'like', "%$search%")
              ->orWhere(DB::raw("CONCAT(nombre_jugador, ' ', apellidos_jugador)"), 'like', "%$search%");

            $columns = ['email_tutor', 'dni_tutor', 'dorsal', 'fechaNacimiento_jugador', 'CdProcedencia'];

            foreach ($columns as $column) {
                if ($column === 'fechaNacimiento_jugador' && is_numeric($search)) {
                    $q->orWhereYear($column, $search);
                } else {
                    $q->orWhere($column, 'like', "%$search%");
                }
            }
        });
    }

    $inscripciones = $query->paginate(6)->withQueryString();
    $totalInscripciones = Inscripcion::count();

    // Contador de duplicados
    $duplicados = DB::table('inscripciones')
        ->select('nombre_jugador', 'apellidos_jugador', DB::raw('COUNT(*) as total'))
        ->groupBy('nombre_jugador', 'apellidos_jugador')
        ->having('total', '>', 1)
        ->count();

    // Registros completos de los duplicados
    $duplicadosDetalles = DB::table('inscripciones')
        ->whereIn(DB::raw("CONCAT(nombre_jugador,' ',apellidos_jugador)"), function($query) {
            $query->select(DB::raw("CONCAT(nombre_jugador,' ',apellidos_jugador)"))
                  ->from('inscripciones')
                  ->groupBy('nombre_jugador','apellidos_jugador')
                  ->havingRaw('COUNT(*) > 1');
        })
        ->orderBy('nombre_jugador')
        ->get();

    return view('admin.inscripciones.index', compact('inscripciones', 'totalInscripciones', 'duplicados', 'duplicadosDetalles'));
}







    //Equipos
    public function equipos(Request $request)
    {
        $search = $request->input('search');

        if ($search) {
            $equipos = Equipo::where('nombre_equipo', 'like', "%$search%")
                ->orWhere('categoria', 'like', "%$search%")
                ->paginate(6);
        } else {
            $equipos = Equipo::paginate(6);
        }
        return view('admin.equipos.equipos', compact('equipos'));
    }

    //Horarios Seleccion de Equipos
    public function horarios_pre()
    {
        $equipos = Equipo::where('tipo','1')->orderBy('apodo')->get();
        return view('admin.horarios.horariosPrev', compact('equipos'));
    }

    //Horario
    public function horarios(Request $request)
    {
        $horario = Horario::where('equipo_id', $request->equipo)->orderBy('dia')->get();
        $equipo = Equipo::find($request->equipo);
        return view('admin.horarios.horarios', compact('horario', 'equipo'));
    }

    //Documentos
    public function documentos(Request $request)
    {
        $search = $request->input('search');

        $query = Documento::query();

        if ($search) {
            $query->where('nombre', 'like', "%$search%")
                ->orWhere('user_id', 'like', "%$search%")
                ->orWhereHas('equipo', function($q) use ($search) {
                    $q->where('apodo', 'like', "%$search%");
                });
        }

        $docs = $query->paginate(6);
        
        return view('admin.documentos.documentos', compact('docs'));
    }


    public function indexPartidos(Request $request)
{
    $search = $request->input('search');

    $partidos = Partido::with(['equipoLocal', 'equipoVisitante']) // Cargar relaciones
        ->whereHas('equipoLocal', function ($query) use ($search) {
            $query->where('apodo', 'like', "%$search%");
        })
        ->orWhereHas('equipoVisitante', function ($query) use ($search) {
            $query->where('apodo', 'like', "%$search%");
        })
        ->paginate(6);

    return view('admin.partidos.index', compact('partidos'));
}


    //Posts
    public function indexPosts()
    {
        $posts = Post::paginate(6);

        return view('admin.posts.index', compact('posts'));
    }
    
    //mejoras
    public function indexMejoras()
    {
        $mejoras = Mejora::paginate(6);

        return view('admin.mejoras.mejoras_index', compact('mejoras'));
    }
    
    
    //pre-inscripciones


    public function preinscripciones(Request $request)
    {
    $search = $request->input('search');
    
    $usersQuery = User::with('jugadores.equipo'); // Cargamos jugadores y sus equipos
    
    if ($search) {
    $usersQuery->where(function ($query) use ($search) {
    $query->where('name', 'like', "%$search%")
    ->orWhere('email', 'like', "%$search%")
    ->orWhereHas('jugadores', function ($q) use ($search) {
    $q->where('nombre', 'like', "%$search%")
    ->orWhere('apellidos', 'like', "%$search%")
    ->orWhereRaw("CONCAT(nombre, ' ', apellidos) LIKE ?", ["%$search%"])
    ->orWhereHas('equipo', function ($eq) use ($search) {
    $eq->where('categoria', 'like', "%$search%");
    });
    });
    });
    }
    
    $users = $usersQuery->paginate(6)->appends(['search' => $search]);
    $totalGeneral = Jugador::count();
    
     return view('admin.pre-inscripciones.index', compact('users', 'search', 'totalGeneral'));
    }
    
        /*****
            Administrador para Angel Vegas
        *****/
    
        public function estados()
            {
                // Aquí podrías pasar datos desde DB si quieres
                return view('admin.control-estados');
            }
            
        public function angelentrenamientos(){
            return view('admin.angel.entrenamiento-general');
        }
        public function angelcompeticiones(){
            return view('admin.angel.competiciones');
        }

    
    
    
    
    //imagenes
    
    public function indexImgs(Request $request)
    {
        $search = $request->input('search');
        $query = Img::query();
    
        if ($search) {
            $query->where('path', 'like', "%$search%");
        }
    
        $imgs = $query->paginate(6);
    
        return view('admin.imgs.imgs', compact('imgs')); // La vista debe existir
    }



    public function eliminarImg($id)
    {
        try {
            $img = Img::findOrFail($id);
            $img->delete();
            return redirect()->route('admin-imgs')->with('eliminado', 'Imagen eliminada correctamente.');
        } catch (Exception $e) {
            return redirect()->route('admin-imgs')->with('error', 'Error al eliminar la imagen.');
        }
    }
    
    public function crearImgIndex()
    {
        return view('admin.imgs.crear'); // Asegúrate de crear esta vista
    }
    
    public function guardarImg(Request $request)
    {
        $request->validate([
            'imagenes' => 'required|array',
            'imagenes.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Valida cada imagen
        ], [
            'imagenes.required' => 'Debes seleccionar al menos una imagen.',
            'imagenes.*.image' => 'Todos los archivos deben ser imágenes.',
            'imagenes.*.mimes' => 'Formato no permitido. Solo se aceptan: jpeg, png, jpg, gif.',
            'imagenes.*.max' => 'Cada imagen debe pesar máximo 2MB.',
        ]);
    
        if ($request->hasFile('imagenes')) {
            foreach ($request->file('imagenes') as $imagen) {
                if ($imagen->isValid()) {
                    $destinationPath = public_path('css/img/home');
                    $fileName = time() . '_' . uniqid() . '.' . $imagen->getClientOriginalExtension();
                    $imagen->move($destinationPath, $fileName);
                    $path = 'css/img/home/' . $fileName;
    
                    Img::create([
                        'path' => $path,
                        'activa' => true,
                    ]);
                }
            }
    
            return redirect()->route('admin-imgs')->with('status', 'Imágenes subidas con éxito.');
        }
    
        return redirect()->route('admin-imgs')->with('error', 'Error al subir las imágenes.');
    }
    
    
    public function updateStatus($id)
    {
        $img = Img::findOrFail($id);  // Cambié Imagen por Img
        $img->activa = !$img->activa;  // Cambiar el estado de activa a inactiva y viceversa
        $img->save();
    
        return redirect()->route('admin-imgs')->with('status', 'Estado de la imagen actualizado.');
    }
    




    // Crud de Usuarios

    public function crearUsuarioIndex()
    {
        $equipos = Equipo::all();
        return view('admin.users.crear', compact('equipos'));
    }


    public function crearUsuarioStore(Request $request)
    {

        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'telefono' => ['required', 'string', 'min:9'],
            'password' => ['required', 'min:8', 'confirmed'],
            'rol' => ['required'],
            'equipo' => ['required'],
        ]);



        if ($request->input('rol') === 'entrenador') {
            $equipoSeleccionado = Equipo::find($request->input('equipo'));
            $entrenadorEquipo = User::where('equipo_id', $request->input('equipo'))
                ->where('rol', 'entrenador')
                ->first();

            if ($entrenadorEquipo) {
                return redirect()->back()->withErrors(['equipo' => 'Este equipo ya ha sido seleccionado por otro entrenador']);
            }
        }

        $equipoSeleccionado = Equipo::find($request->input('equipo'));
        $usuario = new User();
        $usuario->name = $request->input('nombre');
        $usuario->email = $request->input('email');
        $usuario->password = Hash::make($request->input('password'));
        $usuario->rol = $request->input('rol');
        $usuario->telefono = $request->input('telefono');
        $usuario->equipo_id = $request->input('equipo');
        $usuario->equipo = $equipoSeleccionado->categoria;



        if ($usuario->telefono == '640242344') {
            $usuario->assignRole('admin');
        } else if ($usuario->rol == 'entrenador') {
            $usuario->assignRole('entrenador');
        } else {
            $usuario->assignRole('familiar');
        }
        $usuario->save();



        if ($request->input('rol') === 'familiar') {
            $entrenador = User::where('equipo_id', $request->input('equipo'))
                ->where('rol', 'entrenador')
                ->first();

            $contacto = new Contacto();
            $contacto->nombre = $request->input('nombre');
            $contacto->telefono = $request->input('telefono');
            $contacto->correo = $request->input('email');
            $contacto->entrenador_id = $entrenador->id;
            $contacto->user_id = $usuario->id;
            $contacto->save();
        }


        return redirect()->route('admin-users')->with('status', 'Se ha registrado correctamente');
    }



    public function editarUsuarioIndex($id)
    {
        $equipos = Equipo::all();
        $user = User::find($id);
        $equipo = Equipo::where('id', $user->equipo_id)->first();
        return view('admin.users.editar', compact('equipos', 'user', 'equipo'));
    }


    public function editarUsuarioStore(Request $request)
    {




       $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'emailComunicaciones' => ['required'],
            'telefono' => ['required', 'string', 'min:9'],
            'iban' => ['required', 'string', 'min:15', 'max:34'],
        ]);



        /*
        if ($request->input('rol') === 'entrenador') {
            $equipoSeleccionado = Equipo::find($request->input('equipo'));
            $entrenadorEquipo = User::where('equipo_id', $request->input('equipo'))
                ->where('rol', 'entrenador')
                ->first();

            if ($entrenadorEquipo) {
                return redirect()->back()->withErrors(['equipo' => 'Este equipo ya ha sido seleccionado por otro entrenador']);
            }
        }
*/
        $equipoSeleccionado = Equipo::find($request->input('equipo'));
         $usuario = User::find($request->input('user_id'));

    if (!$usuario) {
        return redirect()->back()->withErrors(['usuario' => 'Usuario no encontrado.']);
    }
        $usuario->name = $request->input('nombre');
        $usuario->email = $request->input('email');
        $usuario->emailComunicaciones = $request->input('emailComunicaciones');
        $usuario->movil = $request->input('telefono');
        $usuario->iban = $request->input('iban');



        // if ($usuario->rol == 'admin') {
        //     // Si el teléfono coincide, asigna el rol 'admin
        //     if ($usuario->hasAnyRole()) {
        //         $usuario->removeRole($usuario->getRoleNames()->first()); // Elimina el rol actual
        //     }

        //     $usuario->assignRole('admin'); // Asigna el nuevo rol
        // } else if ($usuario->rol == 'entrenador') {
        //     // Si el rol es 'entrenador', asigna el rol 'entrenador'
        //     if ($usuario->hasAnyRole()) {
        //         $usuario->removeRole($usuario->getRoleNames()->first()); // Elimina el rol actual
        //     }
        //     $usuario->assignRole('entrenador'); // Asigna el nuevo rol
        // } else {
        //     // En cualquier otro caso, asigna el rol 'familiar'
        //     if ($usuario->hasAnyRole()) {
        //         $usuario->removeRole($usuario->getRoleNames()->first()); // Elimina el rol actual
        //     }
        //     $usuario->assignRole('familiar'); // Asigna el nuevo rol
        // }

        $usuario->save(); // Guarda los cambios en la base de datos





        if ($request->input('rol') === 'familiar') {
            $entrenador = User::where('equipo_id', $request->input('equipo'))
                ->where('rol', 'entrenador')
                ->first();



            $contacto = Contacto::where('user_id', $usuario->id)->first();
            $contacto->nombre = $usuario->name;
            $contacto->telefono = $request->input('telefono');
            $contacto->correo = $request->input('email');
            $contacto->entrenador_id = $entrenador->id;
            $contacto->user_id = $usuario->id;
            $contacto->save();
        }


        return redirect()->route('admin-users')->with('status', 'Se ha actualizado correctamente');
    }

    public function eliminarUsuario($id)
    {
        $user = User::find($id);
        if ($user) {
            $contacto = Contacto::where('user_id', $id)->first();
            if ($contacto) {
                $contacto->delete();
            }
            $user->delete();
            return back()->with('eliminado', "Usuario eliminado correctamente");
        } else {
            return back()->with('error', "Usuario no encontrado");
        }
    }




    // Crud de Jugadores
    
    
    public function exportarCsv(Request $request)
{
    $search = $request->input('search');

    $query = \DB::table('inscripciones');

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where(DB::raw("CONCAT(nombre_tutor, ' ', '')"), 'like', "%$search%")
              ->orWhere(DB::raw("CONCAT(nombre_tutor, ' ', '')"), 'like', "%$search%")
              ->orWhere(DB::raw("CONCAT(nombre_jugador, ' ', apellidos_jugador)"), 'like', "%$search%");

            $columns = ['email_tutor', 'dni_tutor', 'dorsal', 'fechaNacimiento_jugador', 'CdProcedencia'];

            foreach ($columns as $column) {
                if ($column === 'fechaNacimiento_jugador' && is_numeric($search)) {
                    $q->orWhereYear($column, $search);
                } else {
                    $q->orWhere($column, 'like', "%$search%");
                }
            }
        });
    }

    $rows = $query->get();
    $columns = \Schema::getColumnListing('inscripciones');

    $filename = "inscripciones_filtradas.csv";
    $handle = fopen('php://temp', 'w+');

    // Escribir encabezados
    fputcsv($handle, $columns);

    // Escribir filas filtradas
    foreach ($rows as $row) {
        $data = [];
        foreach ($columns as $col) {
            $data[] = $row->$col;
        }
        fputcsv($handle, $data);
    }

    rewind($handle);
    $csvContent = stream_get_contents($handle);
    fclose($handle);

    return response($csvContent)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
}


// public function exportarCsv()
// {
//     $filename = "inscripciones.csv";
//     $handle = fopen('php://temp', 'w+');

//     // Obtener las columnas de la tabla inscripciones
//     $columns = \Schema::getColumnListing('inscripciones');

//     // Escribir encabezados
//     fputcsv($handle, $columns);

//     // Obtener todos los registros
//     $rows = \DB::table('inscripciones')->get();

//     // Escribir cada fila
//     foreach ($rows as $row) {
//         $data = [];
//         foreach ($columns as $col) {
//             $data[] = $row->$col;
//         }
//         fputcsv($handle, $data);
//     }

//     rewind($handle);
//     $csvContent = stream_get_contents($handle);
//     fclose($handle);

//     return response($csvContent)
//         ->header('Content-Type', 'text/csv')
//         ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
// }



public function exportarJugadoresCsv()
{
    $filename = "jugadores.csv";
    $handle = fopen('php://temp', 'w+');

    // Columnas de la tabla jugadores
    $columns = [
        'nombre',
        'apellidos',
        'foto',
        'sexo',
        'fechaNacimiento',
        'centroProcedencia',
        'cdProcedencia',
        'tallaPantalon',
        'tallaCamiseta',
        'dorsal',
        'nameCamiseta' // en mayúscula según tu requerimiento
    ];

    // Escribir encabezados
    fputcsv($handle, $columns);

    // Obtener todos los registros de la tabla jugadors
    $rows = \DB::table('jugadors')->select($columns)->get();

    // Escribir cada fila
    foreach ($rows as $row) {
        $data = [];
        foreach ($columns as $col) {
            $data[] = $row->$col;
        }
        fputcsv($handle, $data);
    }

    rewind($handle);
    $csvContent = stream_get_contents($handle);
    fclose($handle);

    return response($csvContent)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
}




public function exportarPedidos()
{
    $filename = "jugadores_con_pedidos.csv";
    $handle = fopen('php://temp', 'w+');

    // Obtener las columnas de cada tabla
    $userColumns = \Schema::getColumnListing('users');
    $jugadorColumns = \Schema::getColumnListing('jugadors');

    // Prefijos para evitar conflictos (por ejemplo, id, created_at)
    $userColumnsPrefixed = array_map(fn($col) => 'user_' . $col, $userColumns);
    $jugadorColumnsPrefixed = array_map(fn($col) => 'jugador_' . $col, $jugadorColumns);

    // Escribir encabezados
    fputcsv($handle, array_merge($jugadorColumnsPrefixed, $userColumnsPrefixed));

    // Obtener las relaciones usando la tabla pivote, filtrando los que pidieron ropa
    $relations = \DB::table('users_players')
        ->join('users', 'users_players.userId', '=', 'users.id')
        ->join('jugadors', 'users_players.jugadorId', '=', 'jugadors.id')
        ->where(function ($query) {
            $query->where('jugadors.camisetaLocal', 1)
                  ->orWhere('jugadors.camisetaVisitante', 1)
                  ->orWhere('jugadors.cubre', 1)
                  ->orWhere('jugadors.pantalon', 1);
        })
        ->select('users.*', 'jugadors.*')
        ->get();

    // Escribir datos
    foreach ($relations as $relation) {
        $jugadorData = [];
        foreach ($jugadorColumns as $col) {
            $jugadorData[] = $relation->$col;
        }

        $userData = [];
        foreach ($userColumns as $col) {
            $userData[] = $relation->$col;
        }

        fputcsv($handle, array_merge($jugadorData, $userData));
    }

    rewind($handle);
    $csvContent = stream_get_contents($handle);
    fclose($handle);

    return response($csvContent)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
}






    public function crearJugadorIndex()
    {
        $equipos = Equipo::where('tipo','1')->orderBy('apodo')->get();
        return view('admin.jugadores.crear', compact('equipos'));
    }


    public function crearJugadorStore(Request $request)
    {
        
        // dd($request->all());
        $request->validate([
            'nombre' => 'required',
            'apellidos' => 'required',
            'dorsal' => 'required|integer',
            'equipo' => 'required|integer',
        ]);

        $jugadorExistente = Jugador::where('dorsal', $request->dorsal)
            ->where('equipo_id', $request->equipo)
            ->exists();


        if ($jugadorExistente) {
            return redirect()->back()->withErrors(['dorsal' => 'El dorsal ya está en uso en este equipo.'])->withInput();
        }

        $jugador = new Jugador();
        $jugador->nombre = $request->nombre;
        $jugador->apellidos = $request->apellidos;
        $jugador->dorsal = $request->dorsal;
        $jugador->equipo_id = $request->equipo;
        $jugador->save();

        // $jugadorHab = new JugadorHabilidad();
        // $jugadorHab->jugador_id = $jugador->id;
        // $jugadorHab->save();

        $meses = [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];

        // dd($jugador->equipo_id);
        foreach ($meses as $mes) {
            $asistencia = new Asistencia();
            $asistencia->jugador_id = $jugador->id;
            $asistencia->mes = $mes;
            $asistencia->asistidos = 0;
            $asistencia->comportamiento = "Regular";
            // $asistencia->equipo_id = $jugador->equipo_id;
            $asistencia->save();
        }



        return redirect()->route('admin-jugadores')->with('status', "Jugador creado correctamente");
    }




    public function editarJugadorIndex($id)
    {
        $equipos = Equipo::all();
        $jugador = Jugador::find($id);
        // dd($jugador->equipo_id);
        $equipo = Equipo::where('id', $jugador->equipo_id)->first();
        // dd($equipo);

        return view('admin.jugadores.editar', compact('equipos', 'jugador', 'equipo'));
    }


    public function editarJugadorStore(Request $request)
    {

        $request->validate([
            'nombre' => 'required',
            'apellidos' => 'required',
            'dorsal' => 'required',
            'equipo' => 'required'
        ]);

        $jugador = Jugador::find($request->jugador_id);
        $jugador->nombre = $request->nombre;
        $jugador->apellidos = $request->apellidos;
        $jugador->dorsal = $request->dorsal;
        $jugador->equipo_id = $request->equipo;
        $jugador->save();

        return redirect()->route('admin-jugadores')->with('status', "Jugador editado correctamente");
    }

    public function eliminarJugador($id)
    {
        $jugador = Jugador::find($id);

        if (!$jugador) {
            return back()->with('eliminado', "Jugador no encontrado");
        }

        DB::beginTransaction();

        try {

            Asistencia::where('jugador_id', $id)->delete();


            $jugador->delete();

            DB::commit();

            return back()->with('status', "Jugador eliminado correctamente");
        } catch (\Illuminate\Database\QueryException $ex) {
            DB::rollBack();

            $errorCode = $ex->errorInfo[1];
            if ($errorCode == 1451) {
                return back()->with('eliminado', "No se puede eliminar jugador ya que pertenece a foreign");
            } else {
                return back()->with('eliminado', "Error desconocido");
            }
        } catch (\Exception $ex) {
            DB::rollBack();
            return back()->with('eliminado', "Error desconocido");
        }
    }


    // Crud Equipos

    public function crearEquipoIndex()
    {
        $equipos = Equipo::all();
        return view('admin.equipos.crear', compact('equipos'));
    }

    public function crearEquipoStore(Request $request)
    {
        $request->validate([
            'nombre_equipo' => 'required|unique:equipos,nombre_equipo',
            'categoria' => 'required',
            'tipo' => 'required|boolean',
        ]);

        $equipo = new Equipo();
        $equipo->nombre_equipo = $request->nombre_equipo;
        $equipo->categoria = $request->categoria;
        $equipo->localizacion = $request->localizacion;
        $equipo->tipo = $request->tipo;
        
        $equipo->save();

        return redirect()->route('admin-equipos')->with('status', "Equipo creado correctamente");
    }

    public function editarEquipoIndex($id)
    {
        $eSelected = Equipo::findOrFail($id);
        return view('admin.equipos.editar', compact('eSelected'));
    }

    public function editarEquipoStore(Request $request, $id)
    {
        $request->validate([
            'nombre_equipo' => 'required|unique:equipos,nombre_equipo,'.$id,
            'categoria' => 'required',
            'tipo' => 'required|boolean',
        ]);

        $equipo = Equipo::findOrFail($id);
        $equipo->nombre_equipo = $request->nombre_equipo;
        $equipo->categoria = $request->categoria;
        $equipo->localizacion = $request->localizacion;
        $equipo->tipo = $request->tipo;

        $equipo->save();

        return redirect()->route('admin-equipos')->with('status', "Equipo actualizado correctamente");
    }

    public function eliminarEquipo($id)
    {
        $equipo = Equipo::findOrFail($id);
        $equipo->delete();
        return back()->with('eliminado', "Equipo eliminado correctamente");
    }





    // Crud Horarios

    public function crearHorarioIndex($id)
    {
        $horario = Horario::where('equipo_id', $id)->get();
        $equipos = Equipo::all();
        $equipo_id = $id;
        if ($horario->count() > 3) {
            return redirect()->route('admin-horarios-prev')->with('eliminado', "No se pueden añadir más días de entrenamiento")->withInput();
        }
        return view('admin.horarios.crear', compact('equipos', 'horario', 'equipo_id'));
    }

    public function crearHorarioStore(Request $request, $id)
{
    try {
        // Validar que el equipo existe
        if (!Equipo::find($id)) {
            return back()->with('error', "El equipo no existe.");
        }

        // Verificar si ya hay 3 horarios
        $horarioCount = Horario::where('equipo_id', $id)->count();
        if ($horarioCount >= 3) {
            return back()->with('error', "No se pueden añadir más de 3 días de entrenamiento.");
        }

        // Validación de los datos
        $request->validate([
            'dia' => 'required',
            'hora_entrada' => 'required',
            'hora_salida' => 'required'
        ]);

        // Crear el horario
        $horario = new Horario();
        $horario->dia = $request->dia;
        $horario->hora_entrada = $request->hora_entrada;
        $horario->hora_salida = $request->hora_salida;
        $horario->equipo_id = $id;
        $horario->save();

        return back()->with('status', "Horario creado correctamente");
    } catch (\Exception $e) {
        return back()->with('error', "Ocurrió un error: " . $e->getMessage());
    }
}



    public function editarHorarioIndex($id)
    {
        $horario = Horario::find($id);
        return view('admin.horarios.editar', compact('horario'));
    }




    public function eliminarHorario($id)
    {
        $horario = Horario::find($id);
        try {
            $horario->delete();
            return redirect()->route('admin-horarios-prev')->with('status', "Horario eliminado correctamente");
        } catch (\Illuminate\Database\QueryException $ex) {
            $errorCode = $ex->errorInfo[1];
            if ($errorCode == 1451) {
                return back()->with('eliminado', "No se puede eliminar horario ya que pertenece a foreign");
            } else {
                return back()->with('eliminado', "Error desconocido");
            }
        }
    }


    //Crud Documentos


    public function crearDocIndex()
    {
        return view('admin.documentos.insertarAdminDocs');
    }

    public function crearDocStore(Request $request)
    {
         //dd($request);
        //Deberiamos usar el try/catch para evitar perdidas

        $request->validate([
            'nombre' => ['unique:entrenamientos', 'required'],
            'archivo' => ['required', 'file']
        ]);


        try {
            DB::beginTransaction();
            $ent = new Documento();
            $ent->nombre = $request->get('nombre');

            if ($request->hasFile('archivo')) {
                $archivo = $request->file('archivo');
                $archivo->move(public_path('storage/documentos/'), $archivo->getClientOriginalName());
                //$archivo->move(storage_path('app/storage/documentos/'), $archivo->getClientOriginalName());
                $ent->documento = $archivo->getClientOriginalName();
                $ent->user_id = Auth::id();
            
                if(Auth::user()->equipo_id == null){
                    $ent->equipo_id = 999;
                }
                else{
                    $ent->equipo_id = Auth::user()->equipo_id;
                }
                // dd(Auth::user()->equipo_id);
            }
            
            $ent->save();
            DB::commit();
            
        } catch (Exception $e) {
            DB::rollBack();
        }
        return redirect()->route('admin-doc')->with('status', "Archivo subido correctamente");
    }


    public function editarDocIndex($id)
    {
        $doc = Documento::find($id);
        return view('admin.documentos.editarAdminDocs', compact('doc'));
    }


    public function eliminarDoc($id)
    {
        try {
            DB::beginTransaction();
            // Encuentro el id del documento que quiero borrar
            $documento = Documento::find($id);

            if ($documento) {

                $rutaArchivo = public_path('/storage/documentos/' . $documento->documento);

                // Verificar si el archivo existe antes de intentar eliminarlo
                if (file_exists($rutaArchivo)) {
                    // Eliminar el archivo físicamente
                    unlink($rutaArchivo);
                }
                // Eliminar el archivo físicamente utilizando libreria storage ya habiendola hecho public y cogiendo el nombre del documento
                //Storage::delete('public/documentos/' . $documento->documento);

                // Borrar el registro de la base de datos
                $documento->delete();
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        }

        return redirect()->route('admin-doc')->with('status', "Archivo eliminado correctamente");
    }

    public function crearPartidoIndex()
    {
        $partidos = Partido::all();
        $equipos = Equipo::all();
        return view('admin.partidos.crear', compact('partidos', 'equipos'));
    }

    public function crearPartidoStore(Request $request)
    {
        $request->validate([
            'date' => 'required',
            'eq_local' => 'required',
            'eq_vis' => 'required',
            'hora_llegada' => 'required',
            'equipacion' => 'required'
        ]);

        $partido = new Partido();
        $partido->fecha = $request->input('date');
        $partido->local = $request->input('eq_local');
        $partido->visitante = $request->input('eq_vis');
        $partido->horaDeLlegada = $request->input('hora_llegada');
        $partido->equipacion = $request->input('equipacion');
        $partido->save();

        return redirect()->route('admin-partidos')->with('status', "Partido creado correctamente");
    }


    public function editarPartidoIndex($id)
    {
        $equipos = Equipo::all();
        $partido = Partido::find($id);
        return view('admin.partidos.editar', compact('equipos', 'partido'));
    }

    public function editarPartidoStore(Request $request)
    {
        $request->validate([
            'date' => 'required',
            'local' => 'required',
            'vis' => 'required',
            'hora_llegada' => 'required',
            'equipacion' => 'required'
        ]);


        $partido = Partido::find($request->input('partido_id'));
        $partido->fecha = $request->input('date');
        $partido->local = $request->input('local');
        $partido->visitante = $request->input('vis');
        $partido->horaDeLlegada = $request->input('hora_llegada');
        $partido->equipacion = $request->input('equipacion');
        $partido->save();

        return redirect()->route('admin-partidos')->with('status', "Partido creado correctamente");
    }


    public function eliminarPartido($id)
    {
        $partido = Partido::find($id);
        $partido->delete();

        return redirect()->route('admin-partidos')->with('eliminado', 'Partido eliminado correcatamente');
    }

    public function eliminarPost($id)
    {
        $post = Post::find($id);
        $post->delete();

        return redirect()->route('admin-posts')->with('eliminado', 'Post eliminado correcatamente');
    }


    //Apartado Consejos Angel
    public function indexConsejos()
    {
        $consejos = CoachRecommendation::orderBy('published_at', 'desc')->get();
        $equipos = \App\Models\Equipo::all(); // si tienes modelo Equipo
        return view('admin.consejos.index', compact('consejos', 'equipos'));
    }

public function storeConsejo(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'visible_to_team_id' => 'nullable|exists:equipos,id',
        'file' => 'nullable|mimes:pdf|max:10240',
    ]);

    $filePath = null;

    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

        // ✅ Usamos el disco personalizado
        Storage::disk('coach_uploads')->put($filename, file_get_contents($file));

        $filePath = 'uploads/consejos/' . $filename;
    }

    \App\Models\CoachRecommendation::create([
        'title' => $validated['title'],
        'content' => $validated['content'],
        'visible_to_team_id' => $validated['visible_to_team_id'] ?? null,
        'file_path' => $filePath,
        'published_at' => now(),
        'created_by' => auth()->id(),
    ]);

    return redirect()->route('admin-consejos')->with('mensaje', 'Consejo creado correctamente.');
}



/**TIENDA*/
public function orders(Request $request)
    {
        $search = $request->input('search');

        $orders = Order::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('dorsal', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
            $totalAmount = Order::sum('amount');

        return view('admin.orders.index', compact('orders','totalAmount'));
    }

    // NUEVO: Eliminar pedido
    public function deleteOrder(Order $order)
    {
        $order->delete();
        return redirect()->route('admin-orders')->with('eliminado', 'Pedido eliminado correctamente.');
    }

    public function markOrderCompleted($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'paid';
        $order->save();

        return back()->with('status', 'Pedido completado');
    }

/**Productos Web*/
public function products(Request $request)
    {
        $search = $request->input('search');

        $products = Product::with('sizes')
            ->when($search, function($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    // Mostrar formulario para crear producto
    public function crearProducto()
    {
        $sizes = Size::all();
        return view('admin.productos.crear', compact('sizes'));
    }

    // Guardar producto
    public function guardarProducto(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
            'sizes' => 'nullable|array',
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->available = $request->has('available');

        if($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products','public');
        }

        $product->save();

        if($request->sizes) {
            foreach($request->sizes as $sizeId) {
                $product->sizes()->attach($sizeId, ['available' => true]);
            }
        }

        return redirect()->route('admin-products')->with('status', 'Producto creado correctamente.');
    }

    // Mostrar formulario de edición
    public function editarProducto($id)
    {
        $product = Product::with('sizes')->findOrFail($id);
        $sizes = Size::all();
        return view('admin.productos.editar', compact('product','sizes'));
    }

    // Actualizar producto
    public function actualizarProducto(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
            'sizes' => 'nullable|array',
        ]);

        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->available = $request->has('available');

        if($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products','public');
        }

        $product->save();

        // Actualizar tallas
        $product->sizes()->sync($request->sizes ?? []);

        return redirect()->route('admin-products')->with('status', 'Producto actualizado correctamente.');
    }

    // Eliminar producto
    public function eliminarProducto($id)
    {
        $product = Product::findOrFail($id);
        $product->sizes()->detach();
        $product->delete();

        return redirect()->route('admin-products')->with('eliminado', 'Producto eliminado correctamente.');
    }
    
    
    /***** Campus *****///
    public function pagosNavidad()
    {
        $inscripciones = InscripcionNavidad::orderBy('nombre_apellidos_jugador', 'ASC')
            ->paginate(20);
    
        return view('admin.pagos-navidad', compact('inscripciones'));
    }

    
    public function actualizarPagoNavidad($id)
    {
        $inscripcion = InscripcionNavidad::findOrFail($id);
    
        $inscripcion->pagado_efectivo = !$inscripcion->pagado_efectivo;
        $inscripcion->save();
    
        return redirect()->back()->with('success', 'Estado de pago actualizado');
    }
    
    public function exportarResumenNavidadCSV()
{
    $pagados = InscripcionNavidad::where('pagado_efectivo', true)->get();
    $noPagados = InscripcionNavidad::where('pagado_efectivo', false)->get();

    $totalRecaudado = $pagados->sum('ingreso');

    $filename = "resumen_navidad.csv";
    $handle = fopen($filename, 'w+');

    /* ===== PAGADOS ===== */
    fputcsv($handle, ['PAGADOS']);
    fputcsv($handle, ['Jugador', 'Ingreso (€)']);

    foreach ($pagados as $p) {
        fputcsv($handle, [
            $p->nombre_apellidos_jugador,
            $p->ingreso
        ]);
    }

    fputcsv($handle, []);
    fputcsv($handle, ['TOTAL RECAUDADO', $totalRecaudado]);

    /* ===== SEPARADOR ===== */
    fputcsv($handle, []);
    fputcsv($handle, []);
    
    /* ===== NO PAGADOS ===== */
    fputcsv($handle, ['NO PAGADOS']);
    fputcsv($handle, ['Jugador', 'Turno']);

    foreach ($noPagados as $np) {
        fputcsv($handle, [
            $np->nombre_apellidos_jugador,
            $np->turnos  // ajusta el nombre del campo si es distinto
        ]);
    }

    fclose($handle);

    return response()->download($filename)->deleteFileAfterSend();
}



public function inscripcionesSB(Request $request)
{
    $inscripciones = InscripcionSB::with('actividades')
        ->orderBy('nombre_apellidos_jugador', 'ASC')
        ->paginate(20);

    return view('admin.inscripciones-sb', compact('inscripciones'));
}

public function exportarResumenPorActividadCSV()
{
    $filename = "resumen_por_actividad_sb.csv";
    $handle = fopen($filename, 'w+');

    // Cargar actividades con inscripciones
    $actividades = \App\Models\Actividad::withCount('inscripciones')
        ->with('inscripciones')
        ->orderByDesc('inscripciones_count') // Ordenar de mayor a menor
        ->get();

    foreach ($actividades as $actividad) {

        if ($actividad->inscripciones_count > 0) {

            // Título actividad con número de jugadores
            fputcsv($handle, [$actividad->nombre . " ({$actividad->inscripciones_count} jugadores)"]);
            fputcsv($handle, ['Jugador']);

            foreach ($actividad->inscripciones as $inscripcion) {
                fputcsv($handle, [
                    $inscripcion->nombre_apellidos_jugador
                ]);
            }

            // Espaciado
            fputcsv($handle, []);
            fputcsv($handle, []);
        }
    }

    fclose($handle);

    return response()->download($filename)->deleteFileAfterSend();
}


public function actualizarPagoSB($id)
{
    $inscripcion = InscripcionSB::findOrFail($id);
    $inscripcion->pagado_efectivo = !$inscripcion->pagado_efectivo;
    $inscripcion->save();

    return redirect()->back()->with('success', 'Estado de pago actualizado');
}


public function tirosSB()
{
    $inscripciones = InscripcionSB::orderBy('nombre_apellidos_jugador', 'ASC')->get();

    return view('admin.tiros-sb.index', compact('inscripciones'));
}

public function editarTirosSB($id)
{
    $inscripcion = InscripcionSB::findOrFail($id);

    return view('admin.tiros-sb.formulario', compact('inscripcion'));
}

public function guardarTirosSB(Request $request, $id)
{
    $request->validate([
        'p1' => 'required|integer|min:0|max:3',
        'p2' => 'required|integer|min:0|max:3',
        'p3' => 'required|integer|min:0|max:3',
        'p4' => 'required|integer|min:0|max:3',
        'p5' => 'required|integer|min:0|max:3',
    ]);

    $inscripcion = InscripcionSB::findOrFail($id);

    $inscripcion->p1 = $request->p1;
    $inscripcion->p2 = $request->p2;
    $inscripcion->p3 = $request->p3;
    $inscripcion->p4 = $request->p4;
    $inscripcion->p5 = $request->p5;

    $inscripcion->save();

    return redirect()->route('admin.tiros.sb')
        ->with('success', 'Tiros actualizados correctamente');
}

}
