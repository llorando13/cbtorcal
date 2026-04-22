<x-app title="Seleccionar jugador">

<x-header></x-header>

<div style="min-height:calc(100vh - 60px);background:#030712;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:2rem 1rem;font-family:'Poppins',sans-serif;">

    <div style="width:100%;max-width:520px;">

        <div style="text-align:center;margin-bottom:2rem;">
            <span style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Acceso familiar</span>
            <h1 style="color:#f1f5f9;font-size:1.625rem;font-weight:800;margin:.375rem 0 .5rem;letter-spacing:-.03em;">Selecciona el jugador</h1>
            <p style="color:#334155;font-size:.85rem;margin:0;">Elige con qué jugador deseas acceder</p>
        </div>

        <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;overflow:hidden;">
            <form action="{{ route('login.seleccionarJugador') }}" method="POST" style="padding:1.5rem;">
                @csrf

                <div style="display:flex;flex-direction:column;gap:.75rem;margin-bottom:1.5rem;">
                    @foreach($jugadores as $jugador)
                    <label style="cursor:pointer;">
                        <input type="radio" name="jugador_id" value="{{ $jugador->id }}" required style="display:none;" class="jugador-radio">
                        <div class="jugador-card" style="display:flex;align-items:center;gap:1rem;padding:1rem 1.125rem;border:1.5px solid #1e293b;border-radius:.875rem;background:#070d18;transition:all .15s;">
                            <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#f97316,#7c3aed);display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;">
                                🏀
                            </div>
                            <div style="flex:1;">
                                <p style="color:#f1f5f9;font-size:.9rem;font-weight:600;margin:0;">{{ $jugador->nombre }}</p>
                                <p style="color:#475569;font-size:.75rem;margin:.2rem 0 0;">{{ $jugador->equipo->nombre_equipo ?? 'Sin equipo asignado' }}</p>
                            </div>
                            <div class="radio-dot" style="width:18px;height:18px;border-radius:50%;border:1.5px solid #334155;flex-shrink:0;transition:all .15s;"></div>
                        </div>
                    </label>
                    @endforeach
                </div>

                <button type="submit"
                    style="display:block;width:100%;background:#f97316;color:#fff;font-weight:700;font-size:.9rem;font-family:'Poppins',sans-serif;border:none;border-radius:.875rem;padding:.75rem;cursor:pointer;transition:background .15s;">
                    Continuar →
                </button>
            </form>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.jugador-radio').forEach(radio => {
        radio.addEventListener('change', () => {
            // Reset todos
            document.querySelectorAll('.jugador-card').forEach(card => {
                card.style.borderColor = '#1e293b';
                card.style.background  = '#070d18';
                card.querySelector('.radio-dot').style.borderColor = '#334155';
                card.querySelector('.radio-dot').style.background  = 'transparent';
            });
            // Activar el seleccionado
            const card = radio.nextElementSibling;
            card.style.borderColor = '#f97316';
            card.style.background  = 'rgba(249,115,22,.06)';
            card.querySelector('.radio-dot').style.borderColor = '#f97316';
            card.querySelector('.radio-dot').style.background  = '#f97316';
        });
    });
});
</script>

</x-app>