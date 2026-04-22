<x-admin-layout title="Equipos">

    @if(session('status'))   <div class="adm-flash success">✓ {{ session('status') }}</div> @endif
    @if(session('eliminado')) <div class="adm-flash error">{{ session('eliminado') }}</div> @endif

    <div class="adm-card">
        <div class="adm-card-header">
            <form action="{{ route('admin-equipos') }}" method="GET" style="display:flex;gap:.5rem;">
                <input class="adm-input" type="search" name="search" placeholder="Buscar equipo..." value="{{ request('search') }}">
                <button type="submit" class="adm-btn secondary">Buscar</button>
            </form>
            <a href="{{ route('crearEquipoIndex') }}" class="adm-btn">+ Nuevo equipo</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead><tr><th>Nombre</th><th>Apodo</th><th>Categoría</th><th>Género</th><th>Acciones</th></tr></thead>
                <tbody>
                @foreach($equipos as $e)
                <tr>
                    <td style="color:#f1f5f9;font-weight:600;">{{ $e->nombre_equipo }}</td>
                    <td><span class="adm-badge orange">{{ $e->apodo }}</span></td>
                    <td>{{ $e->categoria }}</td>
                    <td>{{ $e->genero ?? '—' }}</td>
                    <td>
                        <div style="display:flex;gap:.375rem;">
                            <a href="{{ route('admin-horarios', ['id' => $e->id]) }}" class="adm-btn secondary">🕐 Horarios</a>
                            <a href="{{ route('eliminarEquipo', ['id' => $e->id]) }}" class="adm-btn danger" onclick="return confirm('¿Eliminar equipo?')">🗑</a>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-admin-layout>