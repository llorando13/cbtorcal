<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;


use Illuminate\Http\Request;



class LoginController extends Controller
{

    public function index(){
        if (!auth()->check()) {
            return view('login.login');
        } else {
            return redirect()->route('inicio')->with('mensaje','Ya estas Logeado');
        }
        }

    public function store(Request $request){
        
        


        $remember=$request->filled('remember');


        $credentials = $request->validate([
            'email' => ['required','string','email'],
            'password' => ['required','string']
        ]);

        if( ! Auth::attempt($credentials,$remember)){
            throw ValidationException::withMessages([
                'email' => 'Credenciales incorrectos'
            ]);
        }
        $request->session()->regenerate();

        $email = $request->input('email');
        $usuario = User::where('email', $email)->first();
        
        // dd($usuario->getRoleNames());
        
        

        if ($usuario) {

    if ($usuario->hasAnyRole(['admin', 'angel', 'club', 'junta'])) {
        return redirect()->route('admin-inicio');
    } elseif ($usuario->hasRole('entrenador')) {
        return redirect()->route('entrenador.index', ['equipo_id' => $usuario->equipo_id]);
    } elseif ($usuario->hasRole('familiar')) {
    // Obtenemos todos los jugadores asociados al familiar
    $jugadores = $usuario->jugadores()->with('equipo')->get();

    // Si solo hay uno, lo redirigimos automáticamente
    if ($jugadores->count() === 1) {
        return redirect()->route('familiar.index', ['equipo_id' => $jugadores->first()->equipo->id]);
    }

    // Si hay más de uno, mostramos vista para elegir jugador
    return view('login.seleccionar_jugador', compact('jugadores'));
    
    } else {
        // Si no tiene ningún rol conocido, puedes redirigir a un error o logout
        Auth::logout();
        return redirect()->route('login')->with('error', 'Acceso no autorizado.');

    }

}



         else {
            // Lógica para manejar el caso en que el usuario no existe en la base de datos
            return redirect()->route('login')->with('error', 'Usuario no encontrado');
        }
    }
    
    public function seleccionarJugador(Request $request)
{
    $request->validate([
        'jugador_id' => 'required|exists:jugadors,id'
    ]);

    $jugador = \App\Models\Jugador::with('equipo')->findOrFail($request->jugador_id);

    if (!$jugador->equipo) {
        return redirect()->route('login')->withErrors(['equipo' => 'El jugador no tiene un equipo asignado.']);
    }

    return redirect()->route('familiar.index', ['equipo_id' => $jugador->equipo->id]);
}


    public function destroy(Request $request){

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return to_route('inicio')->with('mensaje','Sesion cerrada');
    }
}
