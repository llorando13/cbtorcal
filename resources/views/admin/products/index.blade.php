<x-app title="AdminProductos">

    <link rel="stylesheet" href="{{ asset('css/admin-inicio.css') }}">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">

    <x-header></x-header>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif
    @if (session('eliminado'))
        <div class="eliminado">{{ session('eliminado') }}</div>
    @endif

    <x-menuHorizontal>

        <div class="containerAdmin">
            <h2 style="margin: 20px">Productos</h2>

            <div class="tablaContainer">
                <div class="menuVertical">
                    <div class="busqueda">
                        <form action="{{ route('admin-products') }}" method="GET" class="buscar">
                            <input type="search" name="search" class="form-control ml-3"
                                placeholder="Buscar producto">
                            <button type="submit" class="btn">Buscar</button>
                        </form>
                    </div>
                    <div class="crear">
                        <a href="{{ route('crearProducto') }}">
                            <button type="button" class="btn"><span>Nuevo</span></button>
                        </a>

                    </div>
                </div>

                <div class="tabla-responsive" style="overflow-x: auto; width: 100%;">
                    @if ($products->count() > 0)
                        <table class="table" style="min-width: 1200px;">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                    <th>Precio</th>
                    
                                    <th>Disponible</th>
                                    <th>Tallas</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr>
                                        <td>{{ $product->id }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->description }}</td>
                                        <td>{{ number_format($product->price,2) }} €</td>
                                     
                                        <td>{{ $product->available ? 'Sí' : 'No' }}</td>
                                        <td>
                                            @foreach($product->sizes as $size)
                                                <span>{{ $size->name }} {{ $size->pivot->available ? '' : '(No disponible)' }}</span>@if(!$loop->last), @endif
                                            @endforeach
                                        </td>
                                        <td class="actions">
                                            <a href="{{ route('editarProducto', $product->id) }}">
                                                <button type="button" class="btn">Editar</button>
                                            </a>
                                            <form action="{{ route('eliminarProducto', $product->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar producto?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-eliminar">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>No se encontraron productos.</p>
                    @endif
                </div>

                <ul class="pagination">
                    @if (!$products->onFirstPage())
                        <a href="{{ $products->previousPageUrl() }}" class="anterior">Anterior</a>
                    @endif

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="siguiente">Siguiente</a>
                    @endif
                </ul>
            </div>
        </div>

    </x-menuHorizontal>

</x-app>
