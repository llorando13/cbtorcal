<x-app title="Asistencia">
    <x-header></x-header>


        
        

    <link rel="stylesheet" href="{{ asset('css/asistencias.css') }}">

    <div class="container-global d-flex">
        <!-- Menú lateral -->
        <div class="menu-lateral me-3">
            @foreach (['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'] as $m)
                <a href="{{ route('asistencia', ['equipo' => auth()->user()->equipo_id, 'mes' => $m]) }}"
                   class="{{ $m == $mes ? 'active' : '' }}">
                   {{ ucfirst($m) }}
                </a>
            @endforeach
        </div>

        <!-- Calendario de asistencia -->
        <div class="flex-grow-1">
            <h2 class="mb-3 text-center">Asistencia - {{ ucfirst($mes) }}</h2>

            <form action="{{ route('actualizar-todas-asistencias') }}" method="POST" onsubmit="removeBeforeUnloadHandler()">
                @csrf
                <input type="hidden" name="mes" value="{{ $mes }}">

                @forelse ($asistenciasPorDia as $fecha => $asistenciasDia)
                    <div class="calendar-day mb-4 border rounded p-3 shadow-sm">
                        <!-- Día como acordeón -->
                        <h4 class="day-toggle mb-3" style="cursor:pointer;">
                            {{ \Carbon\Carbon::parse($fecha)->locale('es')->isoFormat('dddd D MMMM') }}
                        </h4>
                        <div class="day-content" style="display: none;">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Jugador/a</th>
                                        <th>Asistencia</th>
                                        <th>Comportamiento</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($asistenciasDia as $a)
                                        <tr>
                                            <td>{{ $a->jugador->nombre }} {{ $a->jugador->apellidos }}</td>
                                            <td>
                                                <select name="asistencias[{{ $a->id }}][asistidos]" class="form-select">
                                                    <option value="1" @selected($a->asistidos == 1)>Sí</option>
                                                    <option value="0" @selected($a->asistidos == 0)>No</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="asistencias[{{ $a->id }}][comportamiento]" class="form-select">
                                                    <option value="Bueno" @selected($a->comportamiento == 'Bueno')>Bueno</option>
                                                    <option value="Regular" @selected($a->comportamiento == 'Regular')>Regular</option>
                                                    <option value="Malo" @selected($a->comportamiento == 'Malo')>Malo</option>
                                                </select>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">No hay registros de asistencia para este mes.</p>
                @endforelse

                <div class="text-center mt-3">
                    <button type="submit" class="btn px-4">Actualizar todas</button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/asistencia.js') }}"></script>
    <script>
        // Toggle de acordeón para cada día
        document.querySelectorAll('.day-toggle').forEach(day => {
            day.addEventListener('click', () => {
                const content = day.nextElementSibling;
                content.style.display = content.style.display === 'none' ? 'block' : 'none';
            });
        });
    </script>
</x-app>
