<x-app title="Acceso">

@if(session('status'))
<script>
    window.onload = function() { alert("{{ session('status') }}"); }
</script>
@endif

<x-header></x-header>

<div style="min-height:calc(100vh - 60px);background:#030712;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:2rem 1rem;font-family:'Poppins',sans-serif;">

    <div style="text-align:center;margin-bottom:3rem;">
        <span style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">CB Torcal</span>
        <h1 style="color:#f1f5f9;font-size:1.875rem;font-weight:800;margin:.375rem 0 .5rem;letter-spacing:-.03em;">¿Cómo quieres acceder?</h1>
        <p style="color:#334155;font-size:.875rem;margin:0;">Selecciona tu tipo de perfil para continuar</p>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;width:100%;max-width:560px;">

        {{-- Familiar --}}
        <a href="{{ route('registro.index1') }}"
           style="display:flex;flex-direction:column;align-items:center;gap:1.25rem;background:#0a0f1a;border:1px solid #1e293b;border-radius:1.5rem;padding:2.5rem 1.5rem;text-decoration:none;transition:all .2s;group"
           onmouseover="this.style.borderColor='rgba(249,115,22,.4)';this.style.transform='translateY(-4px)';this.style.boxShadow='0 16px 48px rgba(0,0,0,.5)';"
           onmouseout="this.style.borderColor='#1e293b';this.style.transform='translateY(0)';this.style.boxShadow='none';">
            <div style="width:72px;height:72px;border-radius:50%;background:rgba(249,115,22,.1);border:1.5px solid rgba(249,115,22,.2);display:flex;align-items:center;justify-content:center;font-size:2rem;">
                👨‍👩‍👧
            </div>
            <div style="text-align:center;">
                <p style="color:#f1f5f9;font-size:1rem;font-weight:700;margin:0 0 .375rem;">Familiar</p>
                <p style="color:#475569;font-size:.78rem;line-height:1.5;margin:0;">Padre, madre o tutor del jugador</p>
            </div>
            <span style="color:#f97316;font-size:.8rem;font-weight:600;">Acceder →</span>
        </a>

        {{-- Entrenador --}}
        <a href="{{ route('entrenador.index2') }}"
           style="display:flex;flex-direction:column;align-items:center;gap:1.25rem;background:#0a0f1a;border:1px solid #1e293b;border-radius:1.5rem;padding:2.5rem 1.5rem;text-decoration:none;transition:all .2s;"
           onmouseover="this.style.borderColor='rgba(124,58,237,.4)';this.style.transform='translateY(-4px)';this.style.boxShadow='0 16px 48px rgba(0,0,0,.5)';"
           onmouseout="this.style.borderColor='#1e293b';this.style.transform='translateY(0)';this.style.boxShadow='none';">
            <div style="width:72px;height:72px;border-radius:50%;background:rgba(124,58,237,.1);border:1.5px solid rgba(124,58,237,.2);display:flex;align-items:center;justify-content:center;font-size:2rem;">
                🏀
            </div>
            <div style="text-align:center;">
                <p style="color:#f1f5f9;font-size:1rem;font-weight:700;margin:0 0 .375rem;">Entrenador</p>
                <p style="color:#475569;font-size:.78rem;line-height:1.5;margin:0;">Acceso al área de entrenadores</p>
            </div>
            <span style="color:#7c3aed;font-size:.8rem;font-weight:600;">Acceder →</span>
        </a>

    </div>

    @media (max-width: 480px) {
        .selector-grid { grid-template-columns: 1fr !important; }
    }

</div>

</x-app>