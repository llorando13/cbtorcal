<x-admin-layout title="Usuarios">

    @if(session('status'))  <div class="adm-flash success">✓ {{ session('status') }}</div>  @endif
    @if(session('eliminado')) <div class="adm-flash error">{{ session('eliminado') }}</div> @endif

    <div class="adm-card">
        <div class="adm-card-header">
            <form action="{{ route('admin-users') }}" method="GET" style="display:flex;gap:.5rem;">
                <input class="adm-input" type="search" name="search" placeholder="Buscar usuario..." value="{{ request('search') }}">
                <button type="submit" class="adm-btn secondary">Buscar</button>
            </form>
            <a href="{{ route('crearUsuarioIndex') }}" class="adm-btn">+ Nuevo usuario</a>
        </div>

        <div class="adm-table-wrap">
            @if($users->count() > 0)
            <table class="adm-table">
                <thead><tr>
                    <th>Nombre</th><th>Email</th><th>Rol</th><th>Equipo</th><th>nSerie</th><th>Acciones</th>
                </tr></thead>
                <tbody>
                @foreach($users as $user)
                <tr>
                    <td style="color:#f1f5f9;font-weight:600;">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><span class="adm-badge {{ $user->rol === 'admin' ? 'orange' : ($user->rol === 'entrenador' ? 'purple' : 'gray') }}">{{ $user->rol ?? '—' }}</span></td>
                    <td>{{ $user->equipo_id ?? '—' }}</td>
                    <td style="font-family:monospace;font-size:.75rem;">{{ $user->nSerie ?? '—' }}</td>
                    <td>
                        <div style="display:flex;gap:.375rem;">
                            <a href="{{ route('editarUsuarioIndex', ['id' => $user->id]) }}" class="adm-btn secondary">✏️ Editar</a>
                            <a href="{{ route('eliminarUsuario', ['id' => $user->id]) }}" class="adm-btn danger" onclick="return confirm('¿Eliminar usuario?')">🗑</a>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @else
            <div style="padding:3rem;text-align:center;color:#334155;">No se encontraron usuarios</div>
            @endif
        </div>

        <div class="adm-pagination">
            @if(!$users->onFirstPage())
                <a href="{{ $users->previousPageUrl() }}" class="adm-page-btn">← Anterior</a>
            @endif
            <span style="color:#334155;font-size:.78rem;margin:0 auto;">Página {{ $users->currentPage() }} de {{ $users->lastPage() }}</span>
            @if($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}" class="adm-page-btn">Siguiente →</a>
            @endif
        </div>
    </div>

</x-admin-layout>