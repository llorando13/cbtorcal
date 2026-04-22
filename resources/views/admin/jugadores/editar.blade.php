<x-app title="AdminJugadorEdit">

    <link rel="stylesheet" href="{{asset('css/admin-inicio.css')}}">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">

    <x-header></x-header>

    @if(session('status'))
    <div class="status">
      {{ session('status') }}
    </div>
    @endif

    <x-menuHorizontal>

<form action="{{route('editarJugadorStore')}}" method="POST">
    @csrf
    <br><br><br>

    <h2>Editar Jugador</h2>

    <div class="container-global">

        <div class="container">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" placeholder="{{$jugador->nombre}}" value="{{$jugador->nombre}}" autofocus>
            @error('nombre')
                <small style="color: red">{{$message}}</small>
            @enderror
            <label for="apellidos">Apellidos:</label>
            <input type="text" name="apellidos" id="apellidos" placeholder="{{$jugador->apellidos}}" value="{{$jugador->apellidos}}">
            @error('apellidos')
                <small style="color: red">{{$message}}</small>
            @enderror

        </div>


        <div class="container">

            <label for="apellidos">Dorsal:</label>
            <input type="number" name="dorsal" id="dorsal" placeholder="{{$jugador->dorsal}}" value="{{$jugador->dorsal}}">
            @error('dorsal')
                <small style="color: red">{{$message}}</small>
            @enderror

            <label for="equipo">Seleccione su equipo:</label>
            <select name="equipo" id="equipo" class="rol">
                <option value="{{ $equipo->id }}" selected>{{ $equipo->nombre_equipo }}->{{ $equipo->categoria }}</option>
                @foreach ($equipos as $e)
                    
                    <option value="{{ $e->id }}">{{ $e->nombre_equipo }}->{{ $e->categoria }}</option>
                @endforeach

            </select>
            @error('equipo')
                <small style="color: red">{{$message}}</small>
            @enderror


            <input type="hidden" id="jugador_id" name="jugador_id" value="{{$jugador->id}}">



        </div>

    </div>


    <div class="botones">
        <div class="boton"><button type="submit">Editar Jugador</button></div>
    </div>
</form>

</x-menuHorizontal>

</x-app>


<script>
    document.getElementById('search').addEventListener('input', function() {
        var input, filter, select, option, i;
        input = this.value.toUpperCase();
        filter = input.toUpperCase();
        select = document.getElementById("equipo");
        option = select.getElementsByTagName('option');
        for (i = 0; i < option.length; i++) {
            if (option[i].textContent.toUpperCase().indexOf(filter) > -1) {
                option[i].style.display = "";
            } else {
                option[i].style.display = "none";
            }
        }
    });
</script>
