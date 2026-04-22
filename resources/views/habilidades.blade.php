<x-app title="Habilidades">
    <x-header></x-header>


    <link rel="stylesheet" href="{{ asset('css/habilidades.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>


    <div class="container-btn">

    </div>

    <div class="table-responsive">

        @if (session('status'))
            <div class="status">
                {{ session('status') }}
            </div>
        @endif
        <table class="table">
            <thead>
                <tr>
                    <th>Titulo</th>
                    @foreach ($jugadores as $jugador)
                        <th>{{ $jugador->jugador->nombre }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row">Entrada Izquierda</th>
                    @foreach ($jugadores as $jugador)
                        <td class="mma">{{ $jugador->Entrada_izquierda }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th scope="row">Entrada Derecha</th>
                    @foreach ($jugadores as $jugador)
                        <td class="mma">{{ $jugador->Entrada_derecha }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th scope="row">Tiro en Estatico</th>
                    @foreach ($jugadores as $jugador)
                        <td class="mma">{{ $jugador->Tiro_en_estatico }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th scope="row">Manejo</th>
                    @foreach ($jugadores as $jugador)
                        <td class="mma">{{ $jugador->Manejo }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th scope="row">Fisico</th>
                    @foreach ($jugadores as $jugador)
                        <td class="mma">{{ $jugador->Fisico }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th scope="row">Pase</th>
                    @foreach ($jugadores as $jugador)
                        <td class="mma">{{ $jugador->Pase }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th scope="row">Toma de Desision</th>
                    @foreach ($jugadores as $jugador)
                        <td class="mma">{{ $jugador->Toma_desicion }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th scope="row">Defensa</th>
                    @foreach ($jugadores as $jugador)
                        <td class="mma">{{ $jugador->Defensa }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th scope="row">Media</th>
                    @foreach ($jugadores as $jugador)
                        <td class="mma">{{ $jugador->Nota_Media }}</td>
                    @endforeach
                </tr>

                <tr>
                    <th scope="row">Botones</th>
                    @foreach ($jugadores as $jugador)
                        <td><a data-bs-toggle="modal" data-bs-target="#modalHabilidades{{ $jugador->id }}"><img
                                    src="{{ asset('css/img/editar.png') }}" alt="" class="image-editar"></a>
                        </td>
                        <!-- Modal -->
                        <div class="modal fade" id="modalHabilidades{{ $jugador->id }}" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Modificar Habilidades</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('actualizar-jugador', ['id' => $jugador->id]) }}"
                                            method="POST">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label">Entrada
                                                    Izquierda</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1"
                                                    aria-describedby="emailHelp" name="txtEI"
                                                    value="{{ $jugador->Entrada_izquierda }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label">Entrada
                                                    Derecha</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1"
                                                    aria-describedby="emailHelp" name="txtED"
                                                    value="{{ $jugador->Entrada_derecha }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label">Tiro en
                                                    Estatico</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1"
                                                    aria-describedby="emailHelp" name="txtTE"
                                                    value=" {{ $jugador->Tiro_en_estatico }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label">Manejo</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1"
                                                    aria-describedby="emailHelp" name="txtManejo"
                                                    value=" {{ $jugador->Manejo }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label">Fisico</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1"
                                                    aria-describedby="emailHelp" name="txtFisico"
                                                    value=" {{ $jugador->Fisico }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label">Pase</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1"
                                                    aria-describedby="emailHelp" name="txtPase"
                                                    value=" {{ $jugador->Pase }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label">Toma de
                                                    Desiciones</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1"
                                                    aria-describedby="emailHelp" name="txtTD"
                                                    value=" {{ $jugador->Toma_desicion }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label">Defensa</label>
                                                <input type="text" class="form-control" id="exampleInputEmail1"
                                                    aria-describedby="emailHelp" name="txtDefensa"
                                                    value=" {{ $jugador->Defensa }}">
                                            </div>
                                            <button type="submit" class="btn btn-primary">Actualizar</button>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cerrar</button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach






                </tr>

            </tbody>


        </table>

        <ul class="pagination float-end me-4">

            @if ($jugadores->onFirstPage())
            @else
                <a href="{{ $jugadores->previousPageUrl() }}"
                    class="anterior text-dark text-decoration-none">Anterior</a>
            @endif

            @if ($jugadores->hasMorePages())
                <a href="{{ $jugadores->nextPageUrl() }}"
                    class="siguiente text-dark text-decoration-none">Siguiente</a>
            @endif


        </ul>

    </div>



</x-app>
