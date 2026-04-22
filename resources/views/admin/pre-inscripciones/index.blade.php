<x-admin-layout title="Pre-inscripciones">

    <div class="adm-card">
        <div class="adm-card-header">
            <form action="{{ route('admin-preins') }}" method="GET" style="display:flex;gap:.5rem;">
                <input class="adm-input" type="search" name="search" placeholder="Buscar usuario o jugador..." value="{{ request('search') }}">
                <button type="submit" class="adm-btn secondary">Buscar</button>
            </form>
            @if(isset($totalGeneral))
            <span class="adm-badge orange" style="font-size:.8rem;padding:.35rem .875rem;">Total: {{ $totalGeneral }}</span>
            @endif
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead><tr>
                    <th>Fecha nacimiento</th><th>Jugador</th><th>Equipo / Categoría</th><th>Procedencia</th><th>Total</th>
                </tr></thead>
                <tbody>
                @foreach($users as $user)
                    @foreach($user->jugadores as $jugador)
                    <tr>
                        <td>{{ $jugador->fechaNacimiento }}</td>
                        <td style="color:#f1f5f9;font-weight:600;">{{ $jugador->nombre }} {{ $jugador->apellidos }}</td>
                        <td><span class="adm-badge purple">{{ $jugador->equipo->categoria ?? '—' }}</span></td>
                        <td>{{ $jugador->cdProcedencia }}</td>
                        <td style="color:#f97316;font-weight:700;">{{ $totalGeneral }}</td>
                    </tr>
                    @endforeach
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-admin-layout>