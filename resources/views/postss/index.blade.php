<x-app title="Lista de Post">

    <link rel="stylesheet" href="{{ asset('css/posts.css') }}">

    <x-header></x-header>


    @if (session('mensaje'))
        <script>
            window.onload = function() {
                var mensaje = "{{ session('mensaje') }}";
                if (mensaje && mensaje.trim() !== "") {
                    alert(mensaje);
                }
            }
        </script>
    @endif

    <div class="container">
        <ul class="datos">
            @foreach ($posts as $post)
                <div class="li">
                    <li><a href="{{ route('datos-post', ['id' => $post->id]) }}"><b>{{ $post->titulo }}</b></a></li>
                </div>
            @endforeach
        </ul>

        <a href="{{ route('postear') }}"><button>Postear</button></a>
    </div>




</x-app>
