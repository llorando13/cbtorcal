<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\Storage;
use App\Models\Documento;
use Illuminate\Http\Request;

class DocumentosController extends Controller
{
    public function index($id)
    {

        if (!auth()->check()) {
            return view('login.login')->with("No estas logeado");
        }
        $doc = Documento::all();
        return view('documentos', ['datos' => $doc]);
    }

    public function documentos()
    {
        return view('insertar_archivos.insertar_documentos');
    }


    public function insertar2(Request $request)
{
    // Validacion de al menos un archivo
    $request->validate([
        'nombre' => ['unique:entrenamientos', 'required'],
        'archivos.*' => ['required', 'file'] // Validación para cada archivo dentro del array
    ]);

    try {
        DB::beginTransaction();

        $nombreDocumento = $request->get('nombre');


        if ($request->hasFile('archivos')) {
            foreach ($request->file('archivos') as $archivo) {
                
                $ent = new Documento();
                $ent->nombre = $nombreDocumento; 

                //Mueve el archivo a carpeta storage/documentos
                $archivo->move(public_path('storage/documentos/'), $archivo->getClientOriginalName());

                
                $ent->documento = $archivo->getClientOriginalName();
                $ent->user_id = Auth::id();
                $ent->equipo_id = Auth::user()->equipo_id;

                // Guardar cada documento en la base de datos
                $ent->save();
            }
        }

        DB::commit();
    } catch (Exception $e) {
        DB::rollBack();
        return redirect()->route('documentos', ['id' => Auth::id()])->with('status', "Error al subir los archivos: " . $e->getMessage());
    }

    return redirect()->route('documentos', ['id' => Auth::id()])->with('status', "Archivos subidos correctamente");
}


    public function eliminarArchivo2($id)
    {
        try {
            DB::beginTransaction();

            $documento = Documento::find($id);

            if ($documento) {

                $rutaArchivo = public_path('/storage/documentos/' . $documento->documento);


                if (file_exists($rutaArchivo)) {

                    unlink($rutaArchivo);
                }

                //Storage::delete('public/documentos/' . $documento->documento);
                $documento->delete();
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        }

        return redirect()->route('documentos', ['id' => Auth::id()])->with('status', "Archivo eliminado correctamente");
    }
}
