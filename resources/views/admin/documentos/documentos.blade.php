<x-app title="AdminDocumentos">

    <link rel="stylesheet" href="{{ asset('css/admin-inicio.css') }}">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">

    <x-header></x-header>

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
            <h2 style="margin: 20px">Crud de Documentos</h2>

            <div class="tablaContainer">
                <div class="menuVertical">
                    <div class="busqueda">
                        <form action="{{ route('admin-doc') }}" method="GET" class="buscar">
                            <input type="search" name="search" class="form-control ml-3"
                                placeholder="Ingrese el nombre del usuario">
                            <button type="submit" class="btn">Buscar</button>
                        </form>
                    </div>
                    <div class="crear">
                        <a href="{{ route('crearDocIndex') }}">
                            <button type="button" class="btn">
                                <span>Nuevo</span>
                            </button>
                        </a>
                    </div>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Documento</th>
                            <th>Autor</th>
                            <th>Equipo</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>
                    <tbody>
                        @foreach ($docs as $p)
                            <tr>
                                <td>{{ $p->nombre }}</td>
                                <td>
                                    <a href="{{ asset('storage/documentos/' . $p->documento) }}" target="_blank"
                                        class="underline">
                                        {{ $p->documento }}
                                    </a>
                                </td>
                                @if (!isset($p->user->name))
                                    <td>Administrador</td>
                                @else
                                    <td>{{ $p->user->name }}</td>
                                @endif

                                <td>{{ $p->equipo ? $p->equipo->apodo : 'Equipo no asignado' }}</td>


                                <td class="actions">
                                    <!--
                      <a href="{{ route('editarDocIndex', ['id' => $p->id]) }}">
                            <button type="button" class="btn">
                                <span>Editar</span>
                            </button>
                        </a>
                      -->


                                    <a href="{{ route('eliminarDoc', ['id' => $p->id]) }}">
                                        <button type="button" class="btn">
                                            <span>Eliminar</span>
                                        </button>
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
                <ul class="pagination">

                    @if ($docs->onFirstPage())
                    @else
                        <a href="{{ $docs->previousPageUrl() }}" class="anterior">Anterior</a>
                    @endif

                    @if ($docs->hasMorePages())
                        <a href="{{ $docs->nextPageUrl() }}" class="siguiente">Siguiente</a>
                    @endif


                </ul>
            </div>
        </div>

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
