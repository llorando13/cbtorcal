<x-admin-layout title="Jugadores">

    @if(session('status'))   <div class="adm-flash success">✓ {{ session('status') }}</div>   @endif
    @if(session('eliminado')) <div class="adm-flash error">{{ session('eliminado') }}</div> @endif

    <div class="adm-card">
        <div class="adm-card-header">
            <form action="{{ route('admin-jugadores') }}" method="GET" style="display:flex;gap:.5rem;">
                <input class="adm-input" type="search" name="search" placeholder="Buscar jugador..." value="{{ request('search') }}">
                <button type="submit" class="adm-btn secondary">Buscar</button>
            </form>
            <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
                <a href="{{ route('crearJugadorIndex') }}"     class="adm-btn">+ Nuevo</a>
                <a href="{{ route('exportarJugadoresCsv') }}"  class="adm-btn secondary">⬇ CSV</a>
                <a href="{{ route('exportarPedidos') }}"       class="adm-btn secondary">⬇ Pedidos</a>
            </div>
        </div>

        <div class="adm-table-wrap">
            @if($jugadores->count() > 0)
            <table class="adm-table">
                <thead><tr>
                    @foreach(array_keys($jugadores->first()->getAttributes()) as $col)
                    <th>{{ ucfirst($col) }}</th>
                    @endforeach
                    <th>Acciones</th>
                </tr></thead>
                <tbody>
                @foreach($jugadores as $j)
                <tr>
                    @foreach($j->getAttributes() as $val)
                    <td>{{ $val }}</td>
                    @endforeach
                    <td>
                        <div style="display:flex;gap:.375rem;">
                            <a href="{{ route('editarJugadorIndex', ['id' => $j->id]) }}" class="adm-btn secondary">✏️</a>
                            <a href="{{ route('eliminarJugador',    ['id' => $j->id]) }}" class="adm-btn danger" onclick="return confirm('¿Eliminar jugador?')">🗑</a>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @else
            <div style="padding:3rem;text-align:center;color:#334155;">No se encontraron jugadores</div>
            @endif
        </div>

        <div class="adm-pagination">
            @if(!$jugadores->onFirstPage())
                <a href="{{ $jugadores->previousPageUrl() }}" class="adm-page-btn">← Anterior</a>
            @endif
            <span style="color:#334155;font-size:.78rem;margin:0 auto;">Página {{ $jugadores->currentPage() }} de {{ $jugadores->lastPage() }}</span>
            @if($jugadores->hasMorePages())
                <a href="{{ $jugadores->nextPageUrl() }}" class="adm-page-btn">Siguiente →</a>
            @endif
        </div>
    </div>

</x-admin-layout>