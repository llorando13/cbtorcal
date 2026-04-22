<x-app title="AdminPartidoEdit">

    <link rel="stylesheet" href="{{ asset('css/admin-inicio.css') }}">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">

    <x-header></x-header>

    @if (session('status'))
        <div class="status">
            {{ session('status') }}
        </div>
    @endif

    <x-menuHorizontal>

        <form action="{{ route('editarPartidoStore') }}" method="POST">
            @csrf
            <br><br><br>

            <h2>Editar Partido</h2>

            <div class="container-global">

                <div class="container">
                    <label for="date">Fecha:</label>
                    <input type="date" name="date" id="date" placeholder="Introduzca una fecha"
                        value="{{ $partido->fecha }}" autofocus>
                    @error('date')
                        <small style="color: red">{{ $message }}</small>
                    @enderror
                    <label for="hora_llegada">Hora inicio de partido:</label>
                    <input type="time" name="hora_llegada" id="hora_llegada"
                        placeholder="Introduzca una hora de inicio" value="{{ $partido->horaDeLlegada }}">
                    @error('hora_llegada')
                        <small style="color: red">{{ $message }}</small>
                    @enderror

                    <label for="equipacion">Telefono:</label>
                    <input type="text" name="equipacion" id="equipacion" value="{{ $partido->equipacion }}"
                        placeholder="Introduzca color equipacion de juego" title="Ingrese un color para equipacion">
                    @error('equipacion')
                        <small style="color: red">{{ $message }}</small>
                    @enderror

                </div>


                <div class="container">
                    <label for="local">Seleccione equipo local:</label>
                    <select name="local" id="local" class="rol">
                        <option disabled>Seleccione un equipo</option>
                        @foreach ($equipos as $e)
                            <option value="{{ $e->id }}" {{ $partido->local == $e->id ? 'selected' : '' }}>
                                {{ $e->nombre_equipo }}
                            </option>
                        @endforeach
                    </select>
                    @error('local')
                        <small style="color: red">{{ $message }}</small>
                    @enderror
                
                    <label for="vis">Seleccione equipo visitante:</label>
                    <select name="vis" id="vis" class="rol">
                        <option disabled>Seleccione un equipo</option>
                        @foreach ($equipos as $e)
                            <option value="{{ $e->id }}" {{ $partido->vis == $e->id ? 'selected' : '' }}>
                                {{ $e->nombre_equipo }}
                            </option>
                        @endforeach
                    </select>
                    @error('vis')
                        <small style="color: red">{{ $message }}</small>
                    @enderror
                
                    <input type="hidden" value="{{ $partido->id }}" id="partido_id" name="partido_id">
                </div>

            </div>


            <div class="botones">
                <div class="boton"><button type="submit">Editar Usuario</button></div>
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
