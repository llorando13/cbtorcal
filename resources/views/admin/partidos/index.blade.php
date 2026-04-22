<x-admin-layout title="Partidos">

    @if(session('status'))   <div class="adm-flash success">✓ {{ session('status') }}</div> @endif
    @if(session('eliminado')) <div class="adm-flash error">{{ session('eliminado') }}</div> @endif

    <div class="adm-card">
        <div class="adm-card-header">
            <form action="{{ route('admin-partidos') }}" method="GET" style="display:flex;gap:.5rem;">
                <input class="adm-input" type="search" name="search" placeholder="Buscar partido..." value="{{ request('search') }}">
                <button type="submit" class="adm-btn secondary">Buscar</button>
            </form>
            <a href="{{ route('crearPartidoIndex') }}" class="adm-btn">+ Nuevo partido</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead><tr><th>Fecha</th><th>Duelo</th><th>Acciones</th></tr></thead>
                <tbody>
                @foreach($partidos as $p)
                <tr>
                    <td style="color:#f1f5f9;font-weight:600;">{{ $p->date }}</td>
                    <td>{{ $p->duelo ?? ($p->eq_local ?? '—') }}</td>
                    <td>
                        <div style="display:flex;gap:.375rem;">
                            <a href="{{ route('editarPartidoIndex', ['id' => $p->id]) }}" class="adm-btn secondary">✏️</a>
                            <a href="{{ route('eliminarPartido', ['id' => $p->id]) }}" class="adm-btn danger" onclick="return confirm('¿Eliminar partido?')">🗑</a>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-admin-layout>