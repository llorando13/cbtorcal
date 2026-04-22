<?php

namespace App\Http\Controllers;


use App\Models\Jugador;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Mail\ConfirmacionPedidoRopa;
use Illuminate\Support\Facades\Mail;


class JugadorController extends Controller
{
    public function validarNSerie()
    {
        return view('jugadors.validar_nserie');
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
            return redirect()->route('jugadors.create', [
                'user' => $user->id,
                'player' => $jugadores->first()->id
            ]);
        }

    
        // Si hay más de uno, mostrar selección
        return view('jugadors.seleccionar_hijo', [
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
    
    
   public function create(User $user, Request $request)
    {
        $playerId = $request->query('player'); // o input('player') si prefieres
    
        if ($playerId) {
            // Verificamos que el jugador pertenece a ese user
            $jugador = $user->jugadores()->findOrFail($playerId);
        } else {
            // Compatibilidad: si no hay parámetro player, cogemos el primero
            $jugador = $user->jugadores()->firstOrFail();
        }
    
        return view('jugadors.create', compact('user', 'jugador'));
    }


  public function store(Request $request)
    {
        $data = $request->validate([
            'jugador_id' => 'required|exists:jugadors,id',
            'tallaCamiseta' => 'nullable|string|max:20',
            'tallaPantalon' => 'nullable|string|max:20',
            'dorsal' => 'nullable|integer',
            'nameCamiseta' => 'nullable|string|max:50',
            'camisetaLocal' => 'nullable|boolean',
            'camisetaVisitante' => 'nullable|boolean',
            'cubre' => 'nullable|boolean',
            'pantalon' => 'nullable|boolean',
        ]);
    
        $jugador = Jugador::findOrFail($request->jugador_id);
    
        // Solo actualiza los campos permitidos y no vacíos
        $jugador->update([
            'dni' => $request->dni,
            'tallaCamiseta' => $request->tallaCamiseta,
            'tallaPantalon' => $request->tallaPantalon,
            'dorsal' => $request->dorsal,
            'nameCamiseta' => strtoupper($request->nameCamiseta),
            'camisetaLocal' => $request->camisetaLocal ?? 0,
            'camisetaVisitante' => $request->camisetaVisitante ?? 0,
            'cubre' => $request->cubre ?? 0,
            'pantalon' => $request->pantalon ?? 0,
        ]);
        
        $user = $jugador->users->first();
        
    if ($user && $user->email) {
    Mail::to($user->email)->send(new ConfirmacionPedidoRopa($jugador));
}
        


       return redirect()->route('jugadors.validar')->with('success', 'Pedido de equipación realizado con exito.');

    }

}

