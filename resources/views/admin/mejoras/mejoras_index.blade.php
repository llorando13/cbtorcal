<x-app title="AdminPartidos">


    <x-header></x-header>




    <link rel="stylesheet" href="{{ asset('css/admin-inicio.css') }}">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">



    @if (session('status'))
        <div class="status">
            {{ session('status') }}
        </div>
    @endif
    @if (session('eliminado'))
        <div class="eliminado">
            {{ session('eliminado') }}
        </div>
    @endif


    <x-menuHorizontal>

        <div class="containerAdmin">
            <h2 style="margin: 20px">Crud de Mejoras</h2>

            <div class="tablaContainer">
                <div class="menuVertical">
                    <div class="busqueda">
                        <form action="{{ route('admin-partidos') }}" method="GET" class="buscar">
                            <input type="search" name="search" class="form-control ml-3"
                                placeholder="Ingrese el nombre del usuario">
                            <button type="submit" class="btn">Buscar</button>
                        </form>
                    </div>
                    <div class="crear">
                        <a href="{{ route('crearPartidoIndex') }}">
                            <button type="button" class="btn">
                                <span>Nuevo</span>
                            </button>
                        </a>
                    </div>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>titulo</th>
                            <th>Descripcion</th>
                        </tr>

                    </thead>
                    <tbody>
                        @foreach ($mejoras as $p)
                            <tr>
                                <td>{{$p->title}}</td>
                                <td>{{ $p->description }}</td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
                <ul class="pagination">

                    @if ($mejoras->onFirstPage())
                    @else
                        <a href="{{ $partidos->previousPageUrl() }}" class="anterior">Anterior</a>
                    @endif

                    @if ($mejoras->hasMorePages())
                        <a href="{{ $partidos->nextPageUrl() }}" class="siguiente">Siguiente</a>
                    @endif


                </ul>
            </div>
        </div>

        </div>

    </x-menuHorizontal>





</x-app>
