<?php

namespace App\Http\Controllers;

use App\Models\Respuesta;
use App\Models\User;
use Illuminate\Http\Request;

class RespuestaController extends Controller
{
    public function guardar(Request $request)
    {
        $respuesta = new Respuesta();

        $respuesta->contenido = $request->input('respuesta');
        $respuesta->post_id = $request->input('post_id');

        $usuario = User::find($request->input('user_id'));
        if ($usuario) {
            return redirect()->route('datos-post', ['id' => $usuario->id]);
        } else {
            return redirect()->back()->with('error', 'El usuario no existe');
        }
    }
}
