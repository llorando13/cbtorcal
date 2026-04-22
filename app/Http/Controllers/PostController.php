<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Respuesta;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index($equipo)
    {
        $posts = Post::all();

        if (Auth::user()->equipo !== $equipo) {
            abort(403, 'No tienes permiso para acceder a este recurso');
        }
        if ($equipo === 'premini1') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'premini2') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'mini') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'mini2') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'pin') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'infantilm') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'infantilf') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'cadete1m') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'cadete2m') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'junior1m') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'junior2m') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'junior1f') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } elseif ($equipo === 'junior2f') {
            $usuarios = User::where('equipo', $equipo)->pluck('id');

            $posts = Post::whereIn('user_id', $usuarios)->get();
        } else {

            abort(404);
        }

        return view('postss.index', compact('posts'));
    }


    public function postear()
    {
        $usuario = Auth::user();

        // dd($usuario);
        return view('postss.chatear', compact('usuario'));
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'titulo' => ['required', 'string', 'min:4'],
            'mensaje' => ['required', 'string', 'max:255'],
        ]);

        $posts = new Post();

        $posts->titulo = $request->input('titulo');
        $posts->mensaje = $request->input('mensaje');
        $posts->user_id = Auth::id();
        $posts->save();
        $equipo = Auth::user()->equipo;

        session()->flash('status', 'Post creado correctamente');

        return to_route('lista-post', ['equipo' => $equipo]);
    }

    public function datos($id)
    {

        $posts = Post::findOrFail($id);


        $respuestas = $posts->respuestas()->paginate(8);

        return view('postss.datos', compact('posts', 'respuestas'));
    }


    public function enviarRespuestas(Request $request)
    {
        $respuestas = new Respuesta();

        $respuestas->contenido = $request->input('respuesta');
        $respuestas->post_id = $request->input('post_id');
        $respuestas->username = $request->input('username');
        $respuestas->save();

        return back();
    }
}
