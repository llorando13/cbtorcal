<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\User;
use Illuminate\Http\Request;

class ListaContactosController extends Controller
{
    public function index()
    {
        $equipoSeleccionado = auth()->user()->equipo;

        $contactos = User::select()
            ->where('equipo', $equipoSeleccionado)
            ->where('rol', 'familiar')->get();

        //dd($familiaresDelEquipo);

        return view('contactos.lista_contactos', compact('contactos'));
    }


    public function editarNombre(Request $request, $id)
    {
        $contacto = Contacto::findOrFail($id);
        $contacto->nombre = $request->input('nombre');
        $contacto->save();

        return redirect()->back()->with('success', 'Nombre actualizado correctamente');
    }
}
