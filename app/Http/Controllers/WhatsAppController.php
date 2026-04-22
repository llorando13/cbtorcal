<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function redirigirContacto()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->rol === 'familiar') {
                $entrenador = User::where('rol', 'entrenador')
                    ->where('equipo', $user->equipo)
                    ->first();

                if ($entrenador) {
                    $telefono = '34' . $entrenador->telefono;
                } else {
                    $telefono = '34640242344';
                }
            } else {
                return redirect()->route('entrenador.index', auth()->user()->equipo_id)->with('mensaje', 'Eres un entrenador, no puedes contactar contigo mismo');; // Por ejemplo, redirigir a la página de inicio
            }
        } else {
            $telefono = '34640242344';
        }

        $url = 'https://api.whatsapp.com/send?phone=' . $telefono;
        return redirect()->away($url);
    }
}
