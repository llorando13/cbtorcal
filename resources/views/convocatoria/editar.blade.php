<x-app title="Editar">

    <x-header></x-header>
    <link rel="stylesheet" href="{{ asset('css/convocatoria.css') }}">

    <form action="{{ route('guardar-convocatoria') }}" method="POST">
        @csrf


        <div>
            <h2 class="center">Seleccione jugadores para el partido</h2>
        </div>
        <br>
        <div class="container-listado">
            @foreach ($jugadores as $jugador)
                <div>
                    <img src="{{ asset('css/img/perfil.png') }}" alt=""> <!-- ../{{ $jugador->foto }} -->
                    <input type="checkbox" style="cursor: pointer" name="jugadores[]" id="jugador{{ $jugador->id }}"
                        value="{{ $jugador->id }}">
                    <label for="jugador{{ $jugador->id }}" class="label">{{ $jugador->nombre }}</label>

                </div>
            @endforeach
        </div>
        <div class="btn"><button type="submit">Guardar convocatoria</button></div>


    </form>

    @if (session('error'))
        <script>
            alert('{{ session('error') }}');
        </script>
    @endif

    <script src="{{ asset('js/editar_convocados.js') }}"></script>

</x-app>
