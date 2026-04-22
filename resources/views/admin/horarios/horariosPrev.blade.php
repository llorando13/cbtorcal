<x-app title="AdminEquipos">

    <link rel="stylesheet" href="{{asset('css/admin-inicio.css')}}">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">

    <x-header></x-header>

    @if(session('status'))
    <div class="status">
      {{ session('status') }}
    </div>
    @endif
    @if(session('eliminado'))
    <div class="eliminado">
      {{ session('eliminado') }}
    </div>
    @endif


    <x-menuHorizontal>

        <div class="containerAdmin">
            <h2 style="margin: 20px">Selección Previa</h2>
            <form action="{{route('admin-horarios')}}" method="POST">
                @csrf
                <h3 style="margin: 0 auto">Seleccione un equipo para modificar su horario</h3>
                <div class="container-global">
                    <div class="container">
                        <label for="equipo">Seleccione su equipo:</label>
                        <select name="equipo" id="equipo" class="rol">
                            <option disabled selected>Selecione un equipo</option>
                            @foreach ($equipos as $equipo)
                                
                                    <option value="{{ $equipo->id }}">{{ $equipo->apodo }}</option>
                               
                            @endforeach

                        </select>
                        @error('equipo')
                            <small style="color: red">{{$message}}</small>
                        @enderror
                    </div>
                </div>

                <div class="botones">
                    <div class="boton"><button type="submit">Enviar</button></div>
                </div>
            </form>

        </div>

    </x-menuHorizontal>

</x-app>


<script>
    // Obtener referencias de elementos
    var modal = document.getElementById('modalCrearUsuario');
    var btnAbrirModal = document.getElementById("btnAbrirModal");
    var btnCerrarModal = document.getElementById("btnCerrarModal");

    // Abrir el modal cuando se hace clic en el botón
    btnAbrirModal.onclick = function() {
      modal.style.display = "block";
    }

    // Cerrar el modal cuando se hace clic en el botón de cerrar
    btnCerrarModal.onclick = function() {
      modal.style.display = "none";
    }

    // Cerrar el modal cuando se hace clic fuera del contenido
    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = "none";
      }


    }
    </script>
