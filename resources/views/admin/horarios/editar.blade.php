<x-app title="AdminHorarioEdit">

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

    <h2>Editar Horario</h2>

    <div class="container-global">

        <div class="container">
            <label for="dia">Dia:</label>
            <select name="dia" id="dia">Seleccione un dia:
                <option value="{{$horario->dia}}" selected>{{$horario->dia}}</option>
                <option value="Lunes">Lunes</option>
                <option value="Martes">Martes</option>
                <option value="Miercoles">Miércoles</option>
                <option value="Jueves">Jueves</option>
                <option value="Viernes">Viernes</option>
            </select>
            @error('dia')
                <span>{{$message}}</span>
            @enderror

            <label for="hora_entrada">Hora inicio:</label>
            <input type="time" name="hora_entrada" id="hora_entrada" value="{{$horario->hora_entrada}}">
            @error('hora_entrada')
            <span>{{$message}}</span>
            @enderror

            <label for="hora_salida">Hora fin:</label>
            <input type="time" name="hora_salida" id="hora_salida" value="{{$horario->hora_salida}}">
            @error('hora_salida')
            <span>{{$message}}</span>
            @enderror
        </div>
    </div>


    <div class="botones">
        <div class="boton"><button type="submit">Editar Horario</button></div>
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
