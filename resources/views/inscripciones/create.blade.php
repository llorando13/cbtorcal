<x-app title="Pedido de equipación">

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
    .cbt-input:disabled { opacity:.4;cursor:not-allowed; }
    .cbt-select { display:block;width:100%;background:#0f172a;border:1.5px solid #1e293b;border-radius:.75rem;padding:.625rem 1rem;color:#f1f5f9;font-size:.875rem;font-family:'Poppins',sans-serif;outline:none;appearance:none;-webkit-appearance:none;transition:border-color .2s; }
    .cbt-select:focus { border-color:rgba(249,115,22,.6); }
    .cbt-select:disabled { opacity:.35;cursor:not-allowed; }
    .cbt-label { display:block;color:#64748b;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.375rem;font-family:'Poppins',sans-serif; }

    /* Checkbox card de prenda */
    .prenda-cb { display:none; }
    .prenda-card {
        display:flex;align-items:center;gap:.875rem;padding:.875rem 1rem;
        border:1.5px solid #1e293b;border-radius:.875rem;background:#070d18;
        cursor:pointer;transition:all .15s;user-select:none;
    }
    .prenda-card:hover { border-color:#334155; }
    .prenda-cb:checked + .prenda-card {
        border-color:#f97316;background:rgba(249,115,22,.06);
    }
    .prenda-cb:checked + .prenda-card .pcb-dot {
        background:#f97316;border-color:#f97316;
        background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3E%3C/svg%3E");background-size:100%;
    }
    .pcb-dot { width:20px;height:20px;min-width:20px;border-radius:.375rem;border:1.5px solid #334155;background:#0f172a;transition:all .15s; }

    /* Checkbox aceptación */
    .cbt-checkbox { width:1.125rem;height:1.125rem;min-width:1.125rem;border-radius:.375rem;border:1.5px solid #1e293b;background:#0f172a;cursor:pointer;appearance:none;-webkit-appearance:none;transition:all .15s;margin-top:.125rem; }
    .cbt-checkbox:checked { background:#f97316;border-color:#f97316;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3E%3C/svg%3E");background-size:100%; }

    .form-step { display:none; }
    .form-step.active { display:block; }

    .fields-2 { display:grid;grid-template-columns:1fr 1fr;gap:1rem; }
    .col-2 { grid-column:span 2; }
    @media(max-width:500px){ .fields-2{grid-template-columns:1fr;} .col-2{grid-column:span 1;} }
</style>

<div style="min-height:calc(100vh - 60px);background:#030712;display:flex;flex-direction:column;align-items:center;padding:3rem 1rem;font-family:'Poppins',sans-serif;">

    <div style="width:100%;max-width:580px;">

        {{-- Título --}}
        <div style="text-align:center;margin-bottom:2rem;">
            <span style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Temporada 2025/26</span>
            <h1 style="color:#f1f5f9;font-size:1.5rem;font-weight:800;margin:.375rem 0 .5rem;letter-spacing:-.02em;">Pedido de equipación</h1>
            <p style="color:#334155;font-size:.8rem;margin:0;">
                @isset($jugador){{ $jugador->nombre }} {{ $jugador->apellidos }}@else Nueva inscripción @endisset
            </p>
        </div>

        {{-- Tarjeta --}}
        <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.5rem;overflow:hidden;box-shadow:0 24px 64px rgba(0,0,0,.6);">

            {{-- Progreso --}}
            <div style="padding:1.25rem 2rem 1rem;border-bottom:1px solid #1e293b;">
                <div id="step-dots" style="display:flex;gap:.4rem;margin-bottom:.625rem;"></div>
                <div style="background:#1e293b;border-radius:999px;height:3px;">
                    <div id="progress-bar" style="height:3px;border-radius:999px;background:linear-gradient(to right,#f97316,#7c3aed);width:33.3%;transition:width .4s ease;"></div>
                </div>
                <p id="step-label" style="color:#334155;font-size:.72rem;margin-top:.5rem;font-weight:600;letter-spacing:.04em;text-transform:uppercase;">Paso 1 de 3</p>
            </div>

            <form id="equipForm" method="POST" action="{{ route('jugadors.store.ins') }}" style="padding:1.75rem 2rem 2rem;">
                @csrf
                @if(isset($user))
                <input type="hidden" name="user_id"    value="{{ $user->id }}">
                <input type="hidden" name="jugador_id" value="{{ $jugador->id }}">
                @endif

                {{-- ══ PASO 1 — Datos tutor + jugador ══ --}}
                @php $esNuevo = !isset($user); @endphp
                <div class="form-step active">
                    <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.25rem;">👤 Datos del tutor / padre / madre</p>

                    @if($esNuevo)
                    {{-- Modo nueva inscripción: campos editables --}}
                    <div class="fields-2" style="margin-bottom:1.25rem;">
                        <div class="col-2">
                            <label class="cbt-label">Nombre completo <span style="color:#f97316">*</span></label>
                            <input class="cbt-input" type="text" name="name" placeholder="Nombre y ambos apellidos" value="{{ old('name') }}" required>
                        </div>
                        <div>
                            <label class="cbt-label">Email <span style="color:#f97316">*</span></label>
                            <input class="cbt-input" type="email" name="email" placeholder="correo@ejemplo.com" value="{{ old('email') }}" required>
                        </div>
                        <div>
                            <label class="cbt-label">Móvil <span style="color:#f97316">*</span></label>
                            <input class="cbt-input" type="text" name="movil" placeholder="600 000 000" value="{{ old('movil') }}" required>
                        </div>
                        <div>
                            <label class="cbt-label">DNI / NIE tutor <span style="color:#f97316">*</span></label>
                            <input class="cbt-input" type="text" name="dni_tutor" placeholder="Ej: 12345678A" value="{{ old('dni_tutor') }}" required>
                        </div>
                        <div>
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
                    </div>
                    @else
                    {{-- Modo con nSerie: datos del tutor readonly --}}
                    <div style="background:#070d18;border:1px solid #1e293b;border-radius:.875rem;padding:1rem 1.25rem;margin-bottom:1.25rem;display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
                        <div>
                            <p style="color:#334155;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;margin:0 0 .2rem;">Nombre</p>
                            <p style="color:#94a3b8;font-size:.875rem;font-weight:600;margin:0;">{{ $user->name }}</p>
                        </div>
                        <div>
                            <p style="color:#334155;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;margin:0 0 .2rem;">Email</p>
                            <p style="color:#94a3b8;font-size:.875rem;font-weight:600;margin:0;">{{ $user->email }}</p>
                        </div>
                        <div>
                            <p style="color:#334155;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;margin:0 0 .2rem;">Móvil</p>
                            <p style="color:#94a3b8;font-size:.875rem;font-weight:600;margin:0;">{{ $user->movil ?? '—' }}</p>
                        </div>
                    </div>
                    @endif

                    <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1rem;">🏀 Datos del jugador</p>

                    <div class="fields-2">
                        <div>
                            <label class="cbt-label">Nombre <span style="color:#f97316">*</span></label>
                            <input class="cbt-input" type="text" name="nombre" placeholder="Nombre del jugador/a" value="{{ old('nombre', $jugador->nombre ?? '') }}" required>
                        </div>
                        <div>
                            <label class="cbt-label">Apellidos <span style="color:#f97316">*</span></label>
                            <input class="cbt-input" type="text" name="apellidos" placeholder="Apellidos del jugador/a" value="{{ old('apellidos', $jugador->apellidos ?? '') }}" required>
                        </div>
                        <div class="col-2">
                            <label class="cbt-label">DNI / NIE del jugador</label>
                            <input class="cbt-input" type="text" name="dninino" placeholder="Ej: 12345678A" value="{{ old('dni', $jugador->dni ?? '') }}">
                        </div>
                    </div>

                    <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #1e293b;display:flex;justify-content:flex-end;">
                        <button type="button" class="next-step"
                            style="display:inline-flex;align-items:center;gap:.5rem;background:#f97316;color:#fff;font-weight:700;font-size:.875rem;font-family:'Poppins',sans-serif;border:none;border-radius:.875rem;padding:.625rem 1.5rem;cursor:pointer;">
                            Siguiente →
                        </button>
                    </div>
                </div>

                {{-- ══ PASO 2 — Equipación ══ --}}
                <div class="form-step">
                    <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.25rem;">👕 Pedido y personalización</p>

                    {{-- Prendas --}}
                    <p style="color:#64748b;font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.75rem;">Selecciona las prendas</p>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1.5rem;">
                        @foreach(['camisetaLocal'=>['🏠','Camiseta Local'],'camisetaVisitante'=>['✈️','Camiseta Visitante'],'cubre'=>['🧥','Cubre'],'pantalon'=>['👖','Pantalón']] as $name=>[$icon,$label])
                        <div>
                            <input type="hidden" name="{{ $name }}" value="0">
                            <input type="checkbox" name="{{ $name }}" value="1" id="cb_{{ $name }}"
                                   class="prenda-cb" {{ ($jugador->$name ?? false) ? 'checked' : '' }}>
                            <label for="cb_{{ $name }}" class="prenda-card">
                                <div class="pcb-dot"></div>
                                <span style="font-size:1.25rem;">{{ $icon }}</span>
                                <span style="color:#94a3b8;font-size:.8rem;font-weight:600;">{{ $label }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>

                    {{-- Tallas y personalización --}}
                    <div class="fields-2">
                        <div>
                            <label class="cbt-label">Talla camiseta</label>
                            <select name="tallaCamiseta" id="sel_tallaCamiseta" class="cbt-select">
                                <option value="">Seleccionar</option>
                                @foreach(['6','8','10','12','14','XS','S','M','L','XL','2XL','3XL'] as $t)
                                <option value="{{ $t }}" {{ (old('tallaCamiseta',$jugador->tallaCamiseta??'')==$t)?'selected':'' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="cbt-label">Talla pantalón</label>
                            <select name="tallaPantalon" id="sel_tallaPantalon" class="cbt-select">
                                <option value="">Seleccionar</option>
                                @foreach(['6','8','10','12','14','XS','S','M','L','XL','2XL','3XL'] as $t)
                                <option value="{{ $t }}" {{ (old('tallaPantalon',$jugador->tallaPantalon??'')==$t)?'selected':'' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="cbt-label">Dorsal</label>
                            <input class="cbt-input" type="number" name="dorsal" min="0" max="99" placeholder="Ej: 10" value="{{ $jugador->dorsal ?? '' }}">
                        </div>
                        <div>
                            <label class="cbt-label">Nombre en camiseta</label>
                            <input class="cbt-input" type="text" name="nameCamiseta" placeholder="EN MAYÚSCULAS" value="{{ $jugador->nameCamiseta ?? '' }}" style="text-transform:uppercase;">
                        </div>
                    </div>

                    <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #1e293b;display:flex;justify-content:space-between;">
                        <button type="button" class="prev-step"
                            style="display:inline-flex;align-items:center;gap:.5rem;background:#0f172a;color:#64748b;font-weight:600;font-size:.875rem;font-family:'Poppins',sans-serif;border:1px solid #1e293b;border-radius:.875rem;padding:.625rem 1.25rem;cursor:pointer;">
                            ← Atrás
                        </button>
                        <button type="button" class="next-step"
                            style="display:inline-flex;align-items:center;gap:.5rem;background:#f97316;color:#fff;font-weight:700;font-size:.875rem;font-family:'Poppins',sans-serif;border:none;border-radius:.875rem;padding:.625rem 1.5rem;cursor:pointer;">
                            Siguiente →
                        </button>
                    </div>
                </div>

                {{-- ══ PASO 3 — Condiciones ══ --}}
                <div class="form-step">
                    <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.25rem;">📋 Condiciones y precios</p>

                    <div style="background:#070d18;border:1px solid #1e293b;border-radius:.875rem;padding:1.25rem;margin-bottom:1.25rem;font-size:.8rem;color:#64748b;line-height:1.9;">
                        <p style="color:#94a3b8;font-weight:600;margin:0 0 .5rem;">Precios de las equipaciones:</p>
                        <ul style="margin:0 0 1rem;padding-left:1.25rem;color:#64748b;">
                            <li>Camiseta de juego: <strong style="color:#f1f5f9;">15€</strong> (por unidad)</li>
                            <li>Camiseta «cubre»: <strong style="color:#f1f5f9;">20€</strong></li>
                            <li>Pantalón de juego: <strong style="color:#f1f5f9;">15€</strong></li>
                        </ul>

                        <p style="color:#94a3b8;font-weight:600;margin:0 0 .5rem;">Pago por transferencia bancaria:</p>
                        <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:.625rem;padding:.75rem;margin-bottom:1rem;font-family:monospace;font-size:.8rem;color:#94a3b8;line-height:2;">
                            IBAN: <strong style="color:#f1f5f9;">ES8002370603419167426481</strong><br>
                            Titular: <strong style="color:#f1f5f9;">C.B. TORCAL</strong><br>
                            Concepto: <strong style="color:#f97316;">«Pedido Equipaciones» + Nombre Apellidos</strong>
                        </div>

                        <p style="margin:0;color:#475569;font-size:.75rem;">
                            Revise los datos antes de enviar. Recibirá confirmación por email (revise spam).
                            No se aceptan devoluciones ni cambios salvo defectos de fabricación.<br>
                            <strong style="color:#64748b;">Incidencias:</strong> WhatsApp al <strong style="color:#f1f5f9;">640 767 415</strong>
                        </p>
                    </div>

                    <label style="display:flex;align-items:flex-start;gap:.75rem;cursor:pointer;padding:.875rem 1rem;background:#070d18;border:1px solid #1e293b;border-radius:.875rem;margin-bottom:1.5rem;">
                        <input type="checkbox" name="acepto" id="aceptoCondiciones" required class="cbt-checkbox">
                        <span style="color:#64748b;font-size:.8rem;line-height:1.7;">
                            He leído y acepto las condiciones del pedido de equipación.
                        </span>
                    </label>

                    <div style="display:flex;justify-content:space-between;align-items:center;padding-top:1.25rem;border-top:1px solid #1e293b;">
                        <button type="button" class="prev-step"
                            style="display:inline-flex;align-items:center;gap:.5rem;background:#0f172a;color:#64748b;font-weight:600;font-size:.875rem;font-family:'Poppins',sans-serif;border:1px solid #1e293b;border-radius:.875rem;padding:.625rem 1.25rem;cursor:pointer;">
                            ← Atrás
                        </button>
                        <button type="submit"
                            style="display:inline-flex;align-items:center;gap:.625rem;background:linear-gradient(to right,#f97316,#7c3aed);color:#fff;font-weight:800;font-size:.9rem;font-family:'Poppins',sans-serif;border:none;border-radius:.875rem;padding:.75rem 2rem;cursor:pointer;box-shadow:0 0 32px rgba(249,115,22,.25);">
                            ✉ Enviar pedido
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const steps  = document.querySelectorAll('.form-step');
    const bar    = document.getElementById('progress-bar');
    const lbl    = document.getElementById('step-label');
    const dots   = document.getElementById('step-dots');
    let cur = 0; const total = steps.length;

    for (let i = 0; i < total; i++) {
        const d = document.createElement('div'); d.id = 'dot' + i; dots.appendChild(d);
    }

    function updateUI() {
        bar.style.width = ((cur + 1) / total * 100) + '%';
        lbl.textContent = 'Paso ' + (cur + 1) + ' de ' + total;
        for (let i = 0; i < total; i++) {
            const d = document.getElementById('dot' + i);
            if (i < cur)        Object.assign(d.style,{width:'8px',height:'8px',borderRadius:'999px',background:'#7c3aed',transition:'all .3s'});
            else if (i === cur) Object.assign(d.style,{width:'22px',height:'8px',borderRadius:'999px',background:'#f97316',transition:'all .3s'});
            else                Object.assign(d.style,{width:'8px',height:'8px',borderRadius:'999px',background:'#1e293b',transition:'all .3s'});
        }
    }

    function show(idx) {
        steps.forEach((s, i) => s.classList.toggle('active', i === idx));
        updateUI();
        window.scrollTo({top:0, behavior:'smooth'});
    }

    // Validación paso 2 (equipación)
    function validatePaso2() {
        const cb = name => document.querySelector(`input[type="checkbox"][name="${name}"]`).checked;
        const cL = cb('camisetaLocal'), cV = cb('camisetaVisitante'), cu = cb('cubre'), pa = cb('pantalon');

        if (!cL && !cV && !cu && !pa) {
            alert('Debes seleccionar al menos una prenda.');
            return false;
        }
        if ((cL || cV || cu) && !document.querySelector('[name="tallaCamiseta"]').value) {
            alert('La talla de camiseta es obligatoria.');
            return false;
        }
        if ((cL || cV || cu) && !document.querySelector('[name="dorsal"]').value) {
            alert('El dorsal es obligatorio.');
            return false;
        }
        if ((cL || cV || cu) && !document.querySelector('[name="nameCamiseta"]').value.trim()) {
            alert('El nombre en la camiseta es obligatorio.');
            return false;
        }
        if (pa && !document.querySelector('[name="tallaPantalon"]').value) {
            alert('La talla de pantalón es obligatoria.');
            return false;
        }
        return true;
    }

    document.querySelectorAll('.next-step').forEach(b =>
        b.addEventListener('click', () => {
            if (cur === 1 && !validatePaso2()) return;
            if (cur < total - 1) { cur++; show(cur); }
        })
    );
    document.querySelectorAll('.prev-step').forEach(b =>
        b.addEventListener('click', () => { if (cur > 0) { cur--; show(cur); } })
    );

    // Deshabilitar selects según prendas elegidas
    function syncSelects() {
        const cb = name => document.querySelector(`input[type="checkbox"][name="${name}"]`).checked;
        const hasCamiseta = cb('camisetaLocal') || cb('camisetaVisitante') || cb('cubre');
        document.getElementById('sel_tallaCamiseta').disabled = !hasCamiseta;
        document.getElementById('sel_tallaPantalon').disabled = !cb('pantalon');
    }
    ['camisetaLocal','camisetaVisitante','cubre','pantalon'].forEach(n =>
        document.querySelector(`input[type="checkbox"][name="${n}"]`)
                .addEventListener('change', syncSelects)
    );
    syncSelects();
    show(0);
});
</script>

</x-app>