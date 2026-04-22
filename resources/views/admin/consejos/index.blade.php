<x-app title="AdminConsejos">

    <link rel="stylesheet" href="{{ asset('css/admin-inicio.css') }}">
    <x-header></x-header>

    <x-menuHorizontal>
        <div class="containerAdmin">
            <h2 style="margin: 20px;">Consejos del Coordinador</h2>

            @if (session('mensaje'))
                <div style="margin: 10px; color: green; font-weight: bold;">
                    {{ session('mensaje') }}
                </div>
            @endif

            {{-- Formulario de creación --}}
            <div class="crear" style="margin: 20px;">
                <form action="{{ route('admin-consejos.store') }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 10px;">
                    @csrf
                    <label for="title"><strong>Título:</strong></label>
                    <input type="text" name="title" required>

                    <label for="content"><strong>Contenido:</strong></label>
                    <textarea name="content" rows="4" required></textarea>

                    <label for="visible_to_team_id"><strong>Visible para:</strong></label>
                    <select name="visible_to_team_id">
                        <option value="">Todos los equipos</option>
                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                        @endforeach
                    </select>

                    <label for="file"><strong>Archivo PDF (opcional):</strong></label>
                    <input type="file" name="file" accept="application/pdf">

                    <button type="submit" class="btn">Publicar</button>
                </form>
            </div>

            {{-- Tabla de consejos --}}
            <div class="tablaContainer" style="margin-top: 30px;">
                <div class="tabla-responsive" style="overflow-x: auto; width: 100%;">
                    <table class="table" style="min-width: 1000px;">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Visible para</th>
                                <th>Publicado</th>
                                <th>Archivo</th>
                                <th>Contenido</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($consejos as $consejo)
                                <tr>
                                    <td>{{ $consejo->title }}</td>
                                    <td>
                                        @if($consejo->visible_to_team_id)
                                            {{ optional($equipos->find($consejo->visible_to_team_id))->nombre }}
                                        @else
                                            Todos los equipos
                                        @endif
                                    </td>
                                   <td>
                                        {{ $consejo->published_at ? \Carbon\Carbon::parse($consejo->published_at)->format('d/m/Y') : '-' }}
                                    </td>

                                    <td>
                                        @if($consejo->file_path)
                                           <a href="{{ asset($consejo->file_path) }}" target="_blank">Ver PDF</a>

                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td style="max-width: 400px; white-space: pre-line;">{{ Str::limit($consejo->content, 150) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </x-menuHorizontal>

</x-app>
