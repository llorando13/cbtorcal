<x-app title="AdminImagenes">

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
            <h2 style="margin: 20px">Crud de Imágenes</h2>

            <div class="tablaContainer">
                <div class="menuVertical">
                    <div class="busqueda">
                        <form action="{{ route('admin-imgs') }}" method="GET" class="buscar">
                            <input type="search" name="search" class="form-control ml-3"
                                placeholder="Ingrese el nombre de la imagen">
                            <button type="submit" class="btn">Buscar</button>
                        </form>
                    </div>
                    <div class="crear">
                        <a href="{{ route('crearImgIndex') }}">
                            <button type="button" class="btn">
                                <span>Nuevo</span>
                            </button>
                        </a>
                    </div>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($imgs as $img)
                            <tr>
                                <td>
                                    <a href="{{ asset($img->path) }}" target="_blank" class="underline">
                                        {{ $img->path }}
                                    </a>
                                </td>

                                <!-- Estado -->
                                <td>
                                    <form action="{{ route('updateImgStatus', ['id' => $img->id]) }}" method="POST">
                                        @csrf
                                        @method('PATCH') <!-- Usamos PATCH porque estamos modificando el estado de un recurso -->
                                        <button type="submit" class="btn">
                                            <span>{{ $img->activa ? 'Desactivar' : 'Activar' }}</span>
                                        </button>
                                    </form>
                                </td>

                                <td class="actions">
                                    <a href="{{ route('eliminarImg', ['id' => $img->id]) }}">
                                        <button type="button" class="btn">
                                            <span>Eliminar</span>
                                        </button>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Paginación -->
                <ul class="pagination">
                    @if (!$imgs->onFirstPage())
                        <a href="{{ $imgs->previousPageUrl() }}" class="anterior">Anterior</a>
                    @endif
                    @if ($imgs->hasMorePages())
                        <a href="{{ $imgs->nextPageUrl() }}" class="siguiente">Siguiente</a>
                    @endif
                </ul>
            </div>
        </div>
    </x-menuHorizontal>
</x-app>
