<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactoController extends Controller
{
    // Mostrar formulario de contacto
    public function show()
    {
        return view('contacto');
    }

    // Enviar el correo
    public function send(Request $request)
    {
        // Validar los campos del formulario
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email',
            'asunto' => 'required|string|max:255',
            'consulta' => 'required|string',
        ]);
        
        
         // Preparar los datos a enviar
    $data = [
        'nombre' => $validated['nombre'],
        'email' => $validated['correo'],
        'asunto' => $validated['asunto'],
        'consulta' => $validated['consulta'],
    ];

        // Enviar correo
        Mail::to('info@cbtorcal.es')->send(new \App\Mail\ContactoMail($validated));

        // Redirigir con mensaje de éxito
        return redirect()->route('contacto')->with('success', 'Tu mensaje ha sido enviado exitosamente.');
    }
}

