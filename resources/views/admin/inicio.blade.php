<x-admin-layout title="Panel de administración">

    {{-- Stats cards --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1.25rem;margin-bottom:2rem;">
        @php
            $stats = [
                ['🏀','Jugadores', $totalJugadores ?? '—', 'orange'],
                ['👤','Usuarios',  $totalUsuarios  ?? '—', 'purple'],
                ['🛡️','Equipos',   $totalEquipos   ?? '—', 'green'],
                ['📋','Inscripciones', $totalInscripciones ?? '—', 'orange'],
            ];
        @endphp
        @foreach($stats as [$icon, $label, $value, $color])
        <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:1.5rem;">
            <div style="font-size:1.75rem;margin-bottom:.75rem;">{{ $icon }}</div>
            <p style="color:#334155;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin:0 0 .25rem;">{{ $label }}</p>
            <p style="color:#f1f5f9;font-size:1.75rem;font-weight:800;margin:0;font-family:'Poppins',sans-serif;">{{ $value }}</p>
        </div>
        @endforeach
    </div>

    {{-- Accesos rápidos --}}
    <div class="adm-card">
        <div class="adm-card-header">
            <p style="color:#f1f5f9;font-weight:700;font-size:.95rem;margin:0;">Accesos rápidos</p>
        </div>
        <div style="padding:1.5rem;display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:1rem;">
            @foreach([
                ['admin-users',     '👤','Usuarios'],
                ['admin-jugadores', '🏀','Jugadores'],
                ['admin-equipos',   '🛡️','Equipos'],
                ['admin-partidos',  '📋','Partidos'],
                ['admin-preins',    '📝','Pre-inscripciones'],
                ['admin-orders',    '📦','Pedidos'],
            ] as [$route, $icon, $label])
            <a href="{{ route($route) }}" style="display:flex;flex-direction:column;align-items:center;gap:.625rem;background:#070d18;border:1px solid #1e293b;border-radius:1rem;padding:1.25rem 1rem;text-decoration:none;transition:all .15s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                <span style="font-size:1.75rem;">{{ $icon }}</span>
                <span style="color:#64748b;font-size:.78rem;font-weight:600;text-align:center;">{{ $label }}</span>
            </a>
            @endforeach
        </div>
    </div>

</x-admin-layout>