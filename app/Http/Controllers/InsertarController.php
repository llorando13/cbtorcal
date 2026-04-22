<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Entrenamiento;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InsertarController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        return view('insertar_archivos.index');
    }

    public function insertar(Request $request)
    {
        //dd($request);
        //Deberiamos usar el try/catch para evitar perdidas

        $request->validate([
            'nombre' => ['unique:entrenamientos', 'required'],
        ]);


        try {
            DB::beginTransaction();
            $ent = new Entrenamiento();

            $ent->nombre = $request->get('nombre');

            if ($request->hasFile('archivo')) {
                $archivo = $request->file('archivo');
                $archivo->move(public_path('storage/archivos/'), $archivo->getClientOriginalName());
                $ent->documento = $archivo->getClientOriginalName();
                $ent->user_id = Auth::id();
            }
            $ent->save();
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        }
        return redirect()->route('crud')->with('status', "Archivo subido correctamente");
    }

    public function eliminarArchivo($id)
    {
        try {
            DB::beginTransaction();
            $documento = Entrenamiento::find($id);

            if ($documento) {

                $rutaArchivo = public_path('/storage/archivos/' . $documento->documento);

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

        return redirect()->route('crud')->with('status', "Archivo subido correctamente");
    }
}
