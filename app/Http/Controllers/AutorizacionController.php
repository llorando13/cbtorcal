<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AutorizacionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nombre_nino' => 'required',
            'documento' => 'required|mimes:pdf,jpg,png|max:5120',
        ]);
    
        $contenido = file_get_contents($request->file('documento'));
    
        $contenidoCifrado = Crypt::encrypt($contenido);
    
        $nombreArchivo = uniqid('aut_') . '.enc';
    
        Storage::disk('private_docs')
            ->put($nombreArchivo, $contenidoCifrado);
    
        DB::table('autorizaciones')->insert([
            'nombre_nino' => $request->nombre_nino,
            'documento' => $nombreArchivo,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    
        return back()->with('status', 'Documento subido de forma segura 🔐');
    }

}
