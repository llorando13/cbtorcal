<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\User;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function index($id)
    {
        $users = User::find($id);
        
        return view('perfil', compact('users'));
    }

    public function updatePerfil(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'telefono' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->movil = $request->telefono;
        $user->save();

        $contacto = Contacto::where('user_id', $user->id)->first();
        if ($contacto) {
            $contacto->nombre = $user->name;
            $contacto->correo = $user->email;
            $contacto->telefono = $user->telefono;
            $contacto->save();
        }

        return redirect()->route('perfil', ['user' => $user->id])->with('status', "Perfil actualizado correctamente");
    }
}
