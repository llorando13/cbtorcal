<x-app title="Acceso inscripciones">

<x-header></x-header>

<style>
    * { box-sizing: border-box; }
    .cbt-input {
        display:block;width:100%;background:#0f172a;border:1.5px solid #1e293b;
        border-radius:.75rem;padding:.625rem 1rem;color:#f1f5f9;font-size:.875rem;
        font-family:'Poppins',sans-serif;outline:none;
        transition:border-color .2s,box-shadow .2s;-webkit-appearance:none;
    }
    .cbt-input::placeholder { color:#334155; }
    .cbt-input:focus { border-color:rgba(249,115,22,.6);box-shadow:0 0 0 3px rgba(249,115,22,.1); }
    .cbt-input.input-error { border-color:rgba(239,68,68,.6); }
    .cbt-label { display:block;color:#64748b;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.375rem;font-family:'Poppins',sans-serif; }
</style>

<div style="min-height:calc(100vh - 60px);background:#030712;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:2rem 1rem;font-family:'Poppins',sans-serif;">

    <div style="width:100%;max-width:480px;">

        {{-- Logo --}}
        <div style="text-align:center;margin-bottom:2rem;">
            <img src="{{ asset('css/img/Logo_GOD.png') }}" alt="CB Torcal"
                 style="height:3.5rem;width:auto;margin:0 auto .875rem;display:block;filter:drop-shadow(0 0 12px rgba(249,115,22,.4));">
            <h1 style="color:#f1f5f9;font-weight:800;font-size:1.375rem;margin:0 0 .25rem;letter-spacing:-.02em;">Inscripciones 2025/26</h1>
            <p style="color:#334155;font-size:.8rem;margin:0;">Introduce tu número de serie para continuar</p>
        </div>

        {{-- Flash --}}
        @if(session('success'))
        <div style="background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.25);color:#4ade80;border-radius:.875rem;padding:.75rem 1rem;font-size:.875rem;font-weight:500;margin-bottom:1.25rem;text-align:center;">
            ✓ {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div style="background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.25);color:#f87171;border-radius:.875rem;padding:.75rem 1rem;font-size:.875rem;font-weight:500;margin-bottom:1.25rem;">
            ✕ {{ $errors->first() }}
        </div>
        @endif

        {{-- Card principal: número de serie --}}
        <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:1.75rem;margin-bottom:1rem;">
            <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.25rem;">
                <div style="width:40px;height:40px;border-radius:.75rem;background:rgba(249,115,22,.1);border:1px solid rgba(249,115,22,.2);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;">🔑</div>
                <div>
                    <p style="color:#f1f5f9;font-weight:700;font-size:.95rem;margin:0;">Número de serie</p>
                    <p style="color:#475569;font-size:.75rem;margin:.1rem 0 0;">Proporcionado en el correo de preinscripción</p>
                </div>
            </div>

            <form method="POST" action="{{ route('jugadors.procesar.ins') }}">
                @csrf
                <div style="margin-bottom:1rem;">
                    <label class="cbt-label">Código <span style="color:#f97316">*</span></label>
                    <input class="cbt-input {{ $errors->has('nSerie') ? 'input-error' : '' }}"
                           type="text" name="nSerie" placeholder="Ej: USR001234" required autofocus
                           style="font-family:monospace;letter-spacing:.1em;font-size:1rem;">
                </div>
                <button type="submit"
                    style="display:block;width:100%;background:#f97316;color:#fff;font-weight:700;font-size:.9rem;font-family:'Poppins',sans-serif;border:none;border-radius:.875rem;padding:.75rem;cursor:pointer;transition:background .15s;">
                    Continuar →
                </button>
            </form>
        </div>

        {{-- Card recuperación nSerie --}}
        <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:1.75rem;">
            <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.25rem;">
                <div style="width:40px;height:40px;border-radius:.75rem;background:rgba(124,58,237,.1);border:1px solid rgba(124,58,237,.2);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;">📧</div>
                <div>
                    <p style="color:#f1f5f9;font-weight:700;font-size:.95rem;margin:0;">¿Perdiste tu código?</p>
                    <p style="color:#475569;font-size:.75rem;margin:.1rem 0 0;">Te lo enviamos de nuevo a tu email</p>
                </div>
            </div>

            <form method="POST" action="{{ route('enviar.nserie.ins') }}">
                @csrf
                <div style="margin-bottom:1rem;">
                    <label class="cbt-label">Correo electrónico</label>
                    <input class="cbt-input" type="email" name="email" id="emailRecuperacion"
                           placeholder="correo@ejemplo.com" required>
                </div>
                <button type="submit"
                    style="display:block;width:100%;background:#0f172a;color:#94a3b8;font-weight:600;font-size:.875rem;font-family:'Poppins',sans-serif;border:1px solid #1e293b;border-radius:.875rem;padding:.625rem;cursor:pointer;transition:all .15s;">
                    Enviar código
                </button>
            </form>
        </div>

        {{-- Separador --}}
        <div style="display:flex;align-items:center;gap:1rem;margin:.25rem 0;">
            <div style="flex:1;height:1px;background:#1e293b;"></div>
            <span style="color:#334155;font-size:.75rem;font-weight:500;">o</span>
            <div style="flex:1;height:1px;background:#1e293b;"></div>
        </div>

        {{-- Card inscripción nueva --}}
        <a href="{{ route('jugadors.create.ins.nueva') }}"
           style="display:flex;align-items:center;gap:1rem;background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:1.25rem 1.5rem;text-decoration:none;transition:all .2s;"
           onmouseover="this.style.borderColor='rgba(124,58,237,.4)';this.style.transform='translateY(-2px)';"
           onmouseout="this.style.borderColor='#1e293b';this.style.transform='translateY(0)';">
            <div style="width:44px;height:44px;border-radius:.875rem;background:rgba(124,58,237,.1);border:1px solid rgba(124,58,237,.2);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">✨</div>
            <div style="flex:1;">
                <p style="color:#f1f5f9;font-weight:700;font-size:.9rem;margin:0 0 .2rem;">Inscripción nueva</p>
                <p style="color:#475569;font-size:.75rem;margin:0;line-height:1.4;">Primera vez en el club · Sin número de serie</p>
            </div>
            <span style="color:#7c3aed;font-size:1rem;flex-shrink:0;">→</span>
        </a>

    </div>
</div>

</x-app>