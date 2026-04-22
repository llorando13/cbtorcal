<x-app title="AdminEquiposEdit">

    <link rel="stylesheet" href="{{ asset('css/admin-inicio.css') }}">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">

    <x-header></x-header>

    @if (session('status'))
        <div class="status">
            {{ session('status') }}
        </div>
    @endif

    <x-menuHorizontal>

        <form action="{{ route('editarEquipoStore') }}" method="POST">
            @csrf
            <br><br><br>

            <h2>Editar Equipo</h2>

            <div class="container-global">

                <div class="container">
                    <label for="equipo_nombre">Seleccione su nombre:</label>
                    <select name="equipo_nombre" id="equipo_nombre" class="rol">
                        <option disabled selected>Selecione un equipo</option>

                        <option value="Cb Torcal" selected>CB Torcal</option>


                    </select>
                    @error('equipo_nombre')
                        <small style="color: red">{{ $message }}</small>
                    @enderror


                    <label for="localizacion">Localización:</label>
                    <textarea name="localizacion" id="localizacion" cols="100" rows="10"></textarea>



                </div>


            </div>


            <div class="botones">
                <div class="boton"><button type="submit">Crear Equipo</button></div>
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
