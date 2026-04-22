<x-app title="Post">

<x-header></x-header>
<link rel="stylesheet" href="{{asset('css/datos.css')}}">

<div class="container-global">
    @if(session('status'))
    <div class="status">
    {{ session('status') }}
    </div>
    @endif
    <div class="container">
    <div class="texto">
        <h4>{{$posts->titulo}}</h4>
        <p>{{$posts->mensaje}}</p>
    </div>
    <div class="responder-container">
        <div class="creado">{{$posts->user->name}} a las {{$posts->created_at->format('h:m')}} del
            {{$posts->created_at->format('d-m-Y')}}
        </div>
        <div class="responder"><button class="btn-responder" id="btn-responder" onclick="mostrarRespuesta()">Responder</button></div>
    </div>
    </div>
    <div class="respuesta">
        <form action="{{route('enviar_respuestas')}}" method="POST">
            @csrf
            <input type="hidden" name="post_id" id="post_id" value="{{ $posts->id }}">
            <input type="hidden" name="username" id="username" value="{{auth()->user()->name}}">
            <input type="hidden" name="user_id" id="user_id" value="{{ $posts->user->id }}">
            <textarea name="respuesta" id="respuesta" cols="65" rows="5" placeholder="Escriba su respuesta" autofocus></textarea>
            <button type="submit" class="btn">Enviar</button>
        </form>
    </div>

    <div class="container">
        @foreach ($respuestas as $r)

        <div class="texto">
            <b> {{$r->username}}</b>
                {{$r->contenido}}
        </div>

        @endforeach
        <ul class="pagination">

        @if ($respuestas->onFirstPage())
        @else
            <a href="{{ $respuestas->previousPageUrl() }}">Anterior</a>
        @endif

        @if ($respuestas->hasMorePages())
            <a href="{{ $respuestas->nextPageUrl() }}">Siguiente</a>
        @endif


        </ul>
    </div>



</div>




<script src="{{asset('js/respuesta.js')}}"></script>

</x-app>
