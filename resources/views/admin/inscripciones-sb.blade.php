<x-app title="Inscripciones Semana Blanca">

<link rel="stylesheet" href="{{ asset('css/admin-inicio.css') }}">

<x-header></x-header>

<x-menuHorizontal>
    <div class="containerAdmin">

        <h2 style="margin: 20px">Control de inscripciones – Semana Blanca</h2>

        @if(session('success'))
            <p style="margin: 20px; font-weight: bold; color: green;">
                {{ session('success') }}
            </p>
        @endif

        <div class="tablaContainer">

            <div class="menuVertical">
                <div class="busqueda">
                    <form action="{{ route('admin.inscripciones.sb') }}" method="GET" class="buscar">
                        <input
                            type="search"
                            name="search"
                            class="form-control ml-3"
                            placeholder="Buscar jugador">
                        <button type="submit" class="btn">Buscar</button>
                    </form>

                    <a href="{{ route('admin.inscripciones.sb.csv') }}" class="btn btn-success">
                        Descargar resumen CSV
                    </a>
                </div>
            </div>

            <div class="tabla-responsive" style="overflow-x: auto; width:100%;">
                <table class="table" style="min-width: 1100px;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Jugador</th>
                            <th>Ingreso (€)</th>
                            <th>Pagado efectivo</th>
                            <th>Actividades seleccionadas</th>
                            <th>Acción</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($inscripciones as $inscripcion)
                            <tr>
                                <td>{{ $inscripcion->id }}</td>

                                <td>{{ $inscripcion->nombre_apellidos_jugador }}</td>

                                <td>{{ $inscripcion->ingreso }}</td>

                                <td>
                                    @if($inscripcion->pagado_efectivo)
                                        <span style="color:green;font-weight:bold;">Sí</span>
                                    @else
                                        <span style="color:red;font-weight:bold;">No</span>
                                    @endif
                                </td>

                                <td>
                                    @if($inscripcion->actividades->isNotEmpty())
                                        <ul style="padding-left: 15px; margin:0;">
                                            @foreach($inscripcion->actividades as $actividad)
                                                <li>
                                                    <strong>{{ $actividad->nombre }}</strong>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span style="color:#999;">Sin actividades</span>
                                    @endif
                                </td>

                                <td>
                                    <form
                                        action="{{ route('admin.inscripciones.sb.actualizar', $inscripcion->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn"
                                            style="
                                                background-color: {{ $inscripcion->pagado_efectivo ? '#dc3545' : '#28a745' }};
                                                color: white;
                                                border: none;
                                            ">
                                            {{ $inscripcion->pagado_efectivo ? 'Marcar NO pagado' : 'Marcar pagado' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; font-weight:bold;">
                                    No hay inscripciones
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <ul class="pagination">
                @if(!$inscripciones->onFirstPage())
                    <a href="{{ $inscripciones->previousPageUrl() }}" class="anterior">
                        Anterior
                    </a>
                @endif

                @if($inscripciones->hasMorePages())
                    <a href="{{ $inscripciones->nextPageUrl() }}" class="siguiente">
                        Siguiente
                    </a>
                @endif
            </ul>

        </div>

    </div>
</x-menuHorizontal>

</x-app>
