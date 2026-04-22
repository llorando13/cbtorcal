<x-admin-layout title="Horarios">

    @if(session('status'))   <div class="adm-flash success">✓ {{ session('status') }}</div> @endif
    @if(session('eliminado')) <div class="adm-flash error">{{ session('eliminado') }}</div> @endif

    <div style="margin-bottom:1.25rem;display:flex;align-items:center;gap:.75rem;">
        <span style="color:#f1f5f9;font-size:1rem;font-weight:700;font-family:'Poppins',sans-serif;">{{ $equipo->nombre_equipo ?? '' }}</span>
        <span class="adm-badge purple">{{ $equipo->categoria ?? '' }}</span>
    </div>

    <div class="adm-card">
        <div class="adm-card-header">
            <p style="color:#64748b;font-size:.8rem;margin:0;">Máximo 3 horarios por equipo</p>
            @if($horario->count() < 3)
            <a href="{{ route('crearHorarioIndex', ['id' => $equipo->id]) }}" class="adm-btn">+ Añadir horario</a>
            @endif
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead><tr><th>Día</th><th>Entrada</th><th>Salida</th><th>Acciones</th></tr></thead>
                <tbody>
                @foreach($horario as $h)
                <tr>
                    <td style="color:#f1f5f9;font-weight:600;">{{ $h->dia }}</td>
                    <td><span class="adm-badge green">{{ \Carbon\Carbon::parse($h->hora_entrada)->format('H:i') }}h</span></td>
                    <td><span class="adm-badge orange">{{ \Carbon\Carbon::parse($h->hora_salida)->format('H:i') }}h</span></td>
                    <td>
                        <div style="display:flex;gap:.375rem;">
                            <a href="{{ route('editarHorarioIndex', ['id' => $h->id]) }}" class="adm-btn secondary">✏️</a>
                            <a href="{{ route('eliminarHorario', ['id' => $h->id]) }}" class="adm-btn danger" onclick="return confirm('¿Eliminar horario?')">🗑</a>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-admin-layout>