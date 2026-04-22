<x-app title="Pre-inscripción">

{{-- ── Flash messages ─────────────────────────────────────────── --}}
@if(session('success'))
<div style="position:fixed; top:1rem; left:50%; transform:translateX(-50%); z-index:9999; display:flex; align-items:center; gap:.5rem; background:#22c55e; color:#fff; padding:.75rem 1.5rem; border-radius:1rem; box-shadow:0 8px 32px rgba(0,0,0,.5); font-size:.875rem; font-weight:600; font-family:'Poppins',sans-serif;">
    ✓ {{ session('success') }}
</div>
@endif
@if(session('error'))
<div style="position:fixed; top:1rem; left:50%; transform:translateX(-50%); z-index:9999; display:flex; align-items:center; gap:.5rem; background:#ef4444; color:#fff; padding:.75rem 1.5rem; border-radius:1rem; box-shadow:0 8px 32px rgba(0,0,0,.5); font-size:.875rem; font-weight:600; font-family:'Poppins',sans-serif;">
    ✕ {{ session('error') }}
</div>
@endif

<style>
    * { box-sizing: border-box; }

    .cbt-input {
        display: block;
        width: 100%;
        background: #0f172a;
        border: 1.5px solid #1e293b;
        border-radius: .75rem;
        padding: .625rem 1rem;
        color: #f1f5f9;
        font-size: .875rem;
        font-family: 'Poppins', sans-serif;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
        -webkit-appearance: none;
        appearance: none;
    }
    .cbt-input::placeholder { color: #334155; }
    .cbt-input:focus {
        border-color: rgba(249,115,22,.6);
        box-shadow: 0 0 0 3px rgba(249,115,22,.1);
    }
    .cbt-input.input-error {
        border-color: rgba(239,68,68,.6);
        box-shadow: 0 0 0 3px rgba(239,68,68,.1);
    }
    .cbt-input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(.5);
        cursor: pointer;
    }

    .cbt-label {
        display: block;
        color: #64748b;
        font-size: .7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-bottom: .375rem;
        font-family: 'Poppins', sans-serif;
    }

    .rcard {
        display: inline-flex;
        align-items: center;
        gap: .375rem;
        border: 1.5px solid #1e293b;
        border-radius: .75rem;
        padding: .5rem 1.25rem;
        font-size: .8rem;
        font-weight: 500;
        color: #475569;
        cursor: pointer;
        transition: all .15s;
        background: #0f172a;
        user-select: none;
        font-family: 'Poppins', sans-serif;
    }
    .rcard:hover { border-color: #334155; color: #94a3b8; }
    input[type="radio"]:checked + .rcard {
        border-color: #f97316;
        background: rgba(249,115,22,.07);
        color: #f97316;
    }

    .cbt-checkbox {
        width: 1.125rem;
        height: 1.125rem;
        min-width: 1.125rem;
        border-radius: .375rem;
        border: 1.5px solid #1e293b;
        background: #0f172a;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        transition: all .15s;
        margin-top: .125rem;
    }
    .cbt-checkbox:checked {
        background: #f97316;
        border-color: #f97316;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3E%3C/svg%3E");
        background-size: 100%;
    }

    .form-step { display: none; }
    .form-step.active { display: block; }

    .err-msg {
        color: #f87171;
        font-size: .72rem;
        margin-top: .25rem;
        font-weight: 500;
        font-family: 'Poppins', sans-serif;
    }

    .btn-primary {
        display: inline-flex; align-items: center; gap: .5rem;
        background: #f97316; color: #fff; font-weight: 700; font-size: .875rem;
        padding: .625rem 1.5rem; border-radius: .875rem; border: none;
        cursor: pointer; transition: background .2s; font-family: 'Poppins', sans-serif;
    }
    .btn-primary:hover { background: #ea6c0b; }

    .btn-secondary {
        display: inline-flex; align-items: center; gap: .5rem;
        background: #0f172a; color: #64748b; font-weight: 600; font-size: .875rem;
        padding: .625rem 1.25rem; border-radius: .875rem; border: 1px solid #1e293b;
        cursor: pointer; transition: background .2s; font-family: 'Poppins', sans-serif;
    }
    .btn-secondary:hover { background: #1e293b; color: #94a3b8; }

    .step-actions {
        margin-top: 1.75rem;
        padding-top: 1.25rem;
        border-top: 1px solid #1e293b;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .step-actions.end { justify-content: flex-end; }

    .section-label {
        color: #f97316;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        margin-bottom: 1.25rem;
        font-family: 'Poppins', sans-serif;
    }

    .fields-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    .fields-1 {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .col-2 { grid-column: span 2; }

    @media (max-width: 500px) {
        .fields-2 { grid-template-columns: 1fr; }
        .col-2 { grid-column: span 1; }
    }
</style>

{{-- ── Página ──────────────────────────────────────────────────── --}}
<div style="min-height:100vh; background:#030712; display:flex; flex-direction:column; align-items:center; padding: 2.5rem 1rem 3rem; font-family:'Poppins',sans-serif;">

    {{-- Logo --}}
    <div style="text-align:center; margin-bottom:2rem;">
        <img src="{{ asset('css/img/Logo_GOD.png') }}" alt="CB Torcal"
             style="height:4rem; width:auto; margin:0 auto 1rem; display:block; filter:drop-shadow(0 0 16px rgba(249,115,22,.4));">
        <h1 style="color:#f1f5f9; font-weight:800; font-size:1.375rem; letter-spacing:-.02em; margin:0 0 .25rem;">Pre-inscripción</h1>
        <p style="color:#334155; font-size:.8rem; margin:0;">Temporada 2025 / 26 — CB Torcal</p>
    </div>

    {{-- Tarjeta principal --}}
    <div style="width:100%; max-width:580px; background:#0a0f1a; border:1px solid #1e293b; border-radius:1.5rem; overflow:hidden; box-shadow:0 24px 64px rgba(0,0,0,.6);">

        {{-- Cabecera progreso --}}
        <div style="padding:1.5rem 2rem 1rem; border-bottom:1px solid #1e293b;">
            <div id="step-dots" style="display:flex; gap:.4rem; margin-bottom:.75rem;"></div>
            <div style="background:#1e293b; border-radius:999px; height:3px;">
                <div id="progress-bar" style="height:3px; border-radius:999px; background:linear-gradient(to right,#f97316,#7c3aed); width:25%; transition:width .4s ease;"></div>
            </div>
            <p id="step-label" style="color:#334155; font-size:.72rem; margin-top:.5rem; font-weight:600; letter-spacing:.04em; text-transform:uppercase;">Paso 1 de 4</p>
        </div>

        {{-- Error global --}}
        <div id="form-error-global" style="display:none; margin:1rem 2rem 0; background:rgba(239,68,68,.06); border:1px solid rgba(239,68,68,.25); border-radius:.75rem; padding:.75rem 1rem; color:#f87171; font-size:.8rem; font-weight:500;">
            ⚠ Corrige los errores marcados antes de continuar.
        </div>

        {{-- Formulario --}}
        <form method="POST" action="{{ route('registro.store') }}" style="padding:1.75rem 2rem 2rem;">
        @csrf

            {{-- ══════════════ PASO 1 — Jugador ══════════════ --}}
            <div class="form-step active">
                <p class="section-label">🏀 Datos del Jugador</p>

                <div class="fields-2">

                    <div>
                        <label class="cbt-label">Nombre <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="nameNino" placeholder="Nombre del jugador/a" value="{{ old('nameNino') }}" required autofocus>
                    </div>

                    <div>
                        <label class="cbt-label">Apellidos <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="apsNino" placeholder="Apellidos del jugador/a" value="{{ old('apsNino') }}" required>
                    </div>

                    <div>
                        <label class="cbt-label">DNI / NIE <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="dninino" placeholder="Ej: 12345678A" value="{{ old('dninino') }}" required>
                    </div>

                    <div>
                        <label class="cbt-label">Fecha de nacimiento <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="date" name="fechaDeNacimiento" value="{{ old('fechaDeNacimiento') }}" required>
                    </div>

                    <div class="col-2">
                        <label class="cbt-label">Sexo <span style="color:#f97316">*</span></label>
                        <div style="display:flex; gap:.75rem; margin-top:.125rem;">
                            <label><input type="radio" name="sexo" value="masculino" {{ old('sexo')==='masculino'?'checked':'' }} required style="display:none;"><div class="rcard">♂ Masculino</div></label>
                            <label><input type="radio" name="sexo" value="femenino" {{ old('sexo')==='femenino'?'checked':'' }} style="display:none;"><div class="rcard">♀ Femenino</div></label>
                        </div>
                    </div>

                    <div class="col-2">
                        <label class="cbt-label">Domicilio <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="domicilio" placeholder="Calle, número, piso..." value="{{ old('domicilio') }}" required>
                    </div>

                    <div>
                        <label class="cbt-label">Localidad <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="localidad" placeholder="Antequera" value="{{ old('localidad') }}" required>
                    </div>

                    <div>
                        <label class="cbt-label">Código postal <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="codigoPostal" placeholder="29200" value="{{ old('codigoPostal') }}" required>
                    </div>

                    <div>
                        <label class="cbt-label">Provincia <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="provincia" placeholder="Málaga" value="{{ old('provincia') }}" required>
                    </div>

                    <div>
                        <label class="cbt-label">Email comunicaciones <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="emailComunicaciones" placeholder="correo@ejemplo.com" value="{{ old('emailComunicaciones') }}" required>
                    </div>

                    <div>
                        <label class="cbt-label">Teléfono fijo</label>
                        <input class="cbt-input" type="text" name="fijo" placeholder="952 000 000" value="{{ old('fijo') }}">
                    </div>

                    <div>
                        <label class="cbt-label">Teléfono móvil <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="movil" placeholder="600 000 000" value="{{ old('movil') }}" required>
                    </div>

                    <div class="col-2">
                        <label class="cbt-label">Centro escolar <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="centroProcedencia" placeholder="Nombre del colegio o instituto" value="{{ old('centroProcedencia') }}" required>
                    </div>

                    <div class="col-2">
                        <label class="cbt-label">Club de procedencia <span style="color:#f97316">*</span></label>
                        <div style="display:flex; flex-wrap:wrap; gap:.75rem; margin-top:.125rem;">
                            @foreach(['cbtorcal'=>'CB Torcal','otroclub'=>'Otro club','nuevaIncorporacion'=>'Nueva incorporación'] as $val=>$lbl)
                            <label>
                                <input type="radio" name="cdProcedencia" value="{{ $val }}" {{ old('cdProcedencia')===$val?'checked':'' }} {{ $loop->first?'required':'' }} style="display:none;">
                                <div class="rcard">{{ $lbl }}</div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                </div>

                <div class="step-actions end">
                    <button type="button" class="next-step btn-primary">Siguiente →</button>
                </div>
            </div>


            {{-- ══════════════ PASO 2 — Tutor ══════════════ --}}
            <div class="form-step">
                <p class="section-label">👤 Datos del Padre / Madre / Tutor</p>

                <div class="fields-1">
                    <div>
                        <label class="cbt-label">Nombre completo <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="name" placeholder="Nombre y ambos apellidos" value="{{ old('name') }}" required>
                    </div>
                    <div>
                        <label class="cbt-label">Correo electrónico <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="email" name="email" placeholder="correo@ejemplo.com" value="{{ old('email') }}" required>
                    </div>
                    <div>
                        <label class="cbt-label">DNI / NIE <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="dni" placeholder="Ej: 12345678A"
                               pattern="^([XYZ]?\d{7,8}[A-Za-z])$" value="{{ old('dni') }}" required>
                    </div>
                </div>

                <div class="step-actions">
                    <button type="button" class="prev-step btn-secondary">← Atrás</button>
                    <button type="button" class="next-step btn-primary">Siguiente →</button>
                </div>
            </div>


            {{-- ══════════════ PASO 3 — Bancarios ══════════════ --}}
            <div class="form-step">
                <p class="section-label">🏦 Datos Bancarios</p>

                <div style="background:#070d18; border:1px solid #1e293b; border-radius:.875rem; padding:1rem 1.25rem; margin-bottom:1.25rem; font-size:.78rem; color:#475569; line-height:1.9;">
                    <span style="color:#64748b; font-weight:600;">Acreedor:</span> Club Baloncesto Torcal<br>
                    C/ Infante Don Fernando 32, 2ºA · 29200 Antequera (Málaga)
                </div>

                <div class="fields-1">
                    <div>
                        <label class="cbt-label">Titular de la cuenta <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="titularCuenta" placeholder="Nombre y apellidos del titular" value="{{ old('titularCuenta') }}" required>
                    </div>
                    <div>
                        <label class="cbt-label">IBAN <span style="color:#f97316">*</span></label>
                        <input class="cbt-input" type="text" name="iban"
                               placeholder="ES76 2077 0024 0031 0257 5766"
                               pattern="[A-Z]{2}[0-9]{2}[0-9A-Z]{11,30}"
                               value="{{ old('iban') }}" required>
                    </div>

                    <label style="display:flex; align-items:flex-start; gap:.75rem; cursor:pointer; padding:.875rem 1rem; background:#070d18; border:1px solid #1e293b; border-radius:.875rem;">
                        <input type="checkbox" name="consentimientoPago" id="consentimientoPago"
                               value="true" {{ old('consentimientoPago')==='true'?'checked':'' }}
                               class="cbt-checkbox">
                        <span style="color:#475569; font-size:.78rem; line-height:1.7;">
                            He leído y acepto que el pago de cuotas se realizará únicamente mediante domiciliación bancaria.
                            <strong style="color:#64748b;">Será indispensable estar al corriente de las cuotas 2025-26</strong>
                            para renovar la ficha esta temporada.
                        </span>
                    </label>
                </div>

                <div class="step-actions">
                    <button type="button" class="prev-step btn-secondary">← Atrás</button>
                    <button type="button" class="next-step btn-primary">Siguiente →</button>
                </div>
            </div>


            {{-- ══════════════ PASO 4 — Confirmación ══════════════ --}}
            <div class="form-step">
                <div style="text-align:center; padding:2.5rem 0 1.5rem;">
                    <div style="font-size:3.5rem; margin-bottom:1rem; line-height:1;">🏀</div>
                    <h3 style="color:#f1f5f9; font-size:1.25rem; font-weight:800; margin:0 0 .5rem;">¡Todo listo para enviar!</h3>
                    <p style="color:#475569; font-size:.85rem; line-height:1.7; max-width:340px; margin:0 auto;">
                        Comprueba que todos los datos son correctos antes de enviar.<br>
                        Recibirás un <strong style="color:#64748b;">correo de confirmación</strong>.
                    </p>
                </div>

                <div class="step-actions">
                    <button type="button" class="prev-step btn-secondary">← Atrás</button>
                    <button type="submit" style="display:inline-flex; align-items:center; gap:.625rem; background:linear-gradient(to right,#f97316,#7c3aed); color:#fff; font-weight:800; font-size:.9rem; padding:.75rem 2rem; border-radius:.875rem; border:none; cursor:pointer; box-shadow:0 0 32px rgba(249,115,22,.25); font-family:'Poppins',sans-serif; transition:opacity .2s;">
                        ✉ Enviar inscripción
                    </button>
                </div>
            </div>

        </form>
    </div>

    <p style="color:#1e293b; font-size:.72rem; margin-top:2rem;">&copy; CB Torcal {{ date('Y') }}</p>
</div>


<script>
document.addEventListener('DOMContentLoaded', () => {
    const steps       = document.querySelectorAll('.form-step');
    const bar         = document.getElementById('progress-bar');
    const label       = document.getElementById('step-label');
    const globalErr   = document.getElementById('form-error-global');
    const dotsWrap    = document.getElementById('step-dots');
    let cur = 0;
    const total = steps.length;

    // Dots
    for (let i = 0; i < total; i++) {
        const d = document.createElement('div');
        d.id = 'dot' + i;
        dotsWrap.appendChild(d);
    }

    function updateUI() {
        const pct = ((cur + 1) / total) * 100;
        bar.style.width = pct + '%';
        label.textContent = 'Paso ' + (cur + 1) + ' de ' + total;
        for (let i = 0; i < total; i++) {
            const d = document.getElementById('dot' + i);
            if (i < cur)
                Object.assign(d.style, { width:'8px', height:'8px', borderRadius:'999px', background:'#7c3aed', transition:'all .3s' });
            else if (i === cur)
                Object.assign(d.style, { width:'22px', height:'8px', borderRadius:'999px', background:'#f97316', transition:'all .3s' });
            else
                Object.assign(d.style, { width:'8px', height:'8px', borderRadius:'999px', background:'#1e293b', transition:'all .3s' });
        }
    }

    function show(idx) {
        steps.forEach((s, i) => s.classList.toggle('active', i === idx));
        globalErr.style.display = 'none';
        updateUI();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Mantener estilos de radio al recargar con old()
    function syncRadios(step) {
        step.querySelectorAll('input[type="radio"]').forEach(r => {
            const card = r.nextElementSibling;
            if (!card) return;
            if (r.checked) {
                card.style.borderColor = '#f97316';
                card.style.background  = 'rgba(249,115,22,.07)';
                card.style.color       = '#f97316';
            } else {
                card.style.borderColor = '#1e293b';
                card.style.background  = '#0f172a';
                card.style.color       = '#475569';
            }
        });
    }
    document.querySelectorAll('input[type="radio"]').forEach(r =>
        r.addEventListener('change', () => syncRadios(r.closest('.form-step')))
    );

    function err(parent, msg) {
        const old = parent.querySelector('.err-msg');
        if (old) old.remove();
        const d = document.createElement('div');
        d.className = 'err-msg'; d.textContent = msg;
        parent.appendChild(d);
    }

    function validate(idx) {
        const step = steps[idx];
        let ok = true;
        const seen = new Set();

        step.querySelectorAll('.err-msg').forEach(e => e.remove());
        step.querySelectorAll('.cbt-input').forEach(i => i.classList.remove('input-error'));

        step.querySelectorAll('input, select, textarea').forEach(inp => {
            const wrap = inp.closest('div') || inp.parentElement;

            if (inp.type === 'radio' && inp.hasAttribute('required')) {
                if (seen.has(inp.name)) return;
                const grp = step.querySelectorAll(`input[name="${inp.name}"]`);
                if (!Array.from(grp).some(r => r.checked)) {
                    ok = false;
                    // busca el contenedor del grupo de radios
                    const container = inp.closest('.col-2') || inp.closest('[class]') || wrap;
                    err(container, 'Selecciona una opción');
                }
                seen.add(inp.name); return;
            }

            if (inp.name === 'consentimientoPago' && inp.type === 'checkbox') {
                if (!inp.checked) {
                    ok = false;
                    err(inp.closest('label') || wrap, 'Debes aceptar las condiciones');
                }
                return;
            }

            if (inp.type === 'radio' || inp.type === 'checkbox') return;

            if (inp.hasAttribute('required') && !inp.value.trim()) {
                ok = false; inp.classList.add('input-error');
                err(wrap, 'Campo obligatorio'); return;
            }
            if (inp.name === 'dni' && inp.value.trim()) {
                if (!/^([XYZ]?\d{7,8}[A-Za-z])$/i.test(inp.value.trim())) {
                    ok = false; inp.classList.add('input-error');
                    err(wrap, 'DNI o NIE no válido. Ej: 12345678A');
                }
                return;
            }
            if (inp.type === 'email' && inp.value.trim()) {
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(inp.value.trim())) {
                    ok = false; inp.classList.add('input-error');
                    err(wrap, 'Correo no válido');
                }
                return;
            }
            if (inp.name === 'iban' && inp.value.trim()) {
                if (!/^[A-Z]{2}\d{2}[0-9A-Z]{11,30}$/.test(inp.value.trim().replace(/\s/g,''))) {
                    ok = false; inp.classList.add('input-error');
                    err(wrap, 'IBAN no válido. Ej: ES7620770024003102575766');
                }
            }
        });

        if (!ok) globalErr.style.display = 'block';
        return ok;
    }

    document.querySelectorAll('.next-step').forEach(b =>
        b.addEventListener('click', () => {
            if (validate(cur) && cur < total - 1) { cur++; show(cur); }
        })
    );
    document.querySelectorAll('.prev-step').forEach(b =>
        b.addEventListener('click', () => { if (cur > 0) { cur--; show(cur); } })
    );

    steps.forEach(s => syncRadios(s));
    show(0);
});
</script>

</x-app>