<x-app title="Inscripción">

{{-- Flash messages --}}
@if(session('success'))
<div style="position:fixed;top:1rem;left:50%;transform:translateX(-50%);z-index:9999;display:flex;align-items:center;gap:.5rem;background:#22c55e;color:#fff;padding:.75rem 1.5rem;border-radius:1rem;box-shadow:0 8px 32px rgba(0,0,0,.5);font-size:.875rem;font-weight:600;font-family:'Poppins',sans-serif;">✓ {{ session('success') }}</div>
@endif
@if(session('error'))
<div style="position:fixed;top:1rem;left:50%;transform:translateX(-50%);z-index:9999;display:flex;align-items:center;gap:.5rem;background:#ef4444;color:#fff;padding:.75rem 1.5rem;border-radius:1rem;box-shadow:0 8px 32px rgba(0,0,0,.5);font-size:.875rem;font-weight:600;font-family:'Poppins',sans-serif;">✕ {{ session('error') }}</div>
@endif

<style>
* { box-sizing:border-box; }
.cbt-input { display:block;width:100%;background:#0f172a;border:1.5px solid #1e293b;border-radius:.75rem;padding:.625rem 1rem;color:#f1f5f9;font-size:.875rem;font-family:'Poppins',sans-serif;outline:none;transition:border-color .2s,box-shadow .2s;-webkit-appearance:none;appearance:none; }
.cbt-input::placeholder { color:#334155; }
.cbt-input:focus { border-color:rgba(249,115,22,.6);box-shadow:0 0 0 3px rgba(249,115,22,.1); }
.cbt-input.input-error { border-color:rgba(239,68,68,.6);box-shadow:0 0 0 3px rgba(239,68,68,.1); }
.cbt-input[type="date"]::-webkit-calendar-picker-indicator { filter:invert(.5);cursor:pointer; }
.cbt-select { display:block;width:100%;background:#0f172a;border:1.5px solid #1e293b;border-radius:.75rem;padding:.625rem 1rem;color:#f1f5f9;font-size:.875rem;font-family:'Poppins',sans-serif;outline:none;appearance:none;-webkit-appearance:none;transition:border-color .2s; }
.cbt-select:focus { border-color:rgba(249,115,22,.6); }
.cbt-select:disabled { opacity:.35;cursor:not-allowed; }
.cbt-label { display:block;color:#64748b;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.375rem;font-family:'Poppins',sans-serif; }
.rcard { display:inline-flex;align-items:center;gap:.375rem;border:1.5px solid #1e293b;border-radius:.75rem;padding:.5rem 1.25rem;font-size:.8rem;font-weight:500;color:#475569;cursor:pointer;transition:all .15s;background:#0f172a;user-select:none;font-family:'Poppins',sans-serif; }
.rcard:hover { border-color:#334155;color:#94a3b8; }
input[type="radio"]:checked + .rcard { border-color:#f97316;background:rgba(249,115,22,.07);color:#f97316; }
.cbt-checkbox { width:1.125rem;height:1.125rem;min-width:1.125rem;border-radius:.375rem;border:1.5px solid #1e293b;background:#0f172a;cursor:pointer;appearance:none;-webkit-appearance:none;transition:all .15s;margin-top:.125rem; }
.cbt-checkbox:checked { background:#f97316;border-color:#f97316;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3E%3C/svg%3E");background-size:100%; }
/* Prenda checkbox card */
.prenda-cb { display:none; }
.prenda-card { display:flex;align-items:center;gap:.875rem;padding:.875rem 1rem;border:1.5px solid #1e293b;border-radius:.875rem;background:#070d18;cursor:pointer;transition:all .15s;user-select:none; }
.prenda-card:hover { border-color:#334155; }
.prenda-cb:checked + .prenda-card { border-color:#f97316;background:rgba(249,115,22,.06); }
.prenda-cb:checked + .prenda-card .pcb-dot { background:#f97316;border-color:#f97316;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3E%3C/svg%3E");background-size:100%; }
.pcb-dot { width:20px;height:20px;min-width:20px;border-radius:.375rem;border:1.5px solid #334155;background:#0f172a;transition:all .15s; }
/* Consentimiento radio card (CONSIENTO / NO CONSIENTO) */
.consent-group { display:flex;gap:.75rem;flex-wrap:wrap; }
.consent-yes:checked + .rcard { border-color:#22c55e;background:rgba(34,197,94,.07);color:#4ade80; }
.consent-no:checked  + .rcard { border-color:#f87171;background:rgba(239,68,68,.07);color:#f87171; }
.form-step { display:none; }
.form-step.active { display:block; }
.err-msg { color:#f87171;font-size:.72rem;margin-top:.25rem;font-weight:500;font-family:'Poppins',sans-serif; }
.fields-2 { display:grid;grid-template-columns:1fr 1fr;gap:1rem; }
.col-2 { grid-column:span 2; }
.step-actions { margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #1e293b;display:flex;justify-content:space-between;align-items:center; }
.step-actions.end { justify-content:flex-end; }
.btn-primary { display:inline-flex;align-items:center;gap:.5rem;background:#f97316;color:#fff;font-weight:700;font-size:.875rem;padding:.625rem 1.5rem;border-radius:.875rem;border:none;cursor:pointer;transition:background .2s;font-family:'Poppins',sans-serif; }
.btn-primary:hover { background:#ea6c0b; }
.btn-secondary { display:inline-flex;align-items:center;gap:.5rem;background:#0f172a;color:#64748b;font-weight:600;font-size:.875rem;padding:.625rem 1.25rem;border-radius:.875rem;border:1px solid #1e293b;cursor:pointer;transition:background .2s;font-family:'Poppins',sans-serif; }
.btn-secondary:hover { background:#1e293b;color:#94a3b8; }
@media(max-width:500px){ .fields-2{grid-template-columns:1fr;} .col-2{grid-column:span 1;} }
</style>

<div style="min-height:100vh;background:#030712;display:flex;flex-direction:column;align-items:center;justify-content:start;padding:2.5rem 1rem 3rem;font-family:'Poppins',sans-serif;">

    <div style="text-align:center;margin-bottom:2rem;">
        <img src="{{ asset('css/img/Logo_GOD.png') }}" alt="CB Torcal" style="height:4rem;width:auto;margin:0 auto 1rem;display:block;filter:drop-shadow(0 0 16px rgba(249,115,22,.4));">
        <h1 style="color:#f1f5f9;font-weight:800;font-size:1.375rem;letter-spacing:-.02em;margin:0 0 .25rem;">Inscripción oficial</h1>
        <p style="color:#334155;font-size:.8rem;margin:0;">Temporada 2025 / 26 — CB Torcal</p>
    </div>

    <div style="width:100%;max-width:600px;background:#0a0f1a;border:1px solid #1e293b;border-radius:1.5rem;overflow:hidden;box-shadow:0 24px 64px rgba(0,0,0,.6);">

        {{-- Barra progreso --}}
        <div style="padding:1.5rem 2rem 1rem;border-bottom:1px solid #1e293b;">
            <div id="step-dots" style="display:flex;gap:.4rem;margin-bottom:.75rem;"></div>
            <div style="background:#1e293b;border-radius:999px;height:3px;">
                <div id="progress-bar" style="height:3px;border-radius:999px;background:linear-gradient(to right,#f97316,#7c3aed);width:16.6%;transition:width .4s ease;"></div>
            </div>
            <p id="step-label" style="color:#334155;font-size:.72rem;margin-top:.5rem;font-weight:600;letter-spacing:.04em;text-transform:uppercase;">Paso 1 de 6</p>
        </div>

        {{-- Error global --}}
        <div id="form-error-global" style="display:none;margin:1rem 2rem 0;background:rgba(239,68,68,.06);border:1px solid rgba(239,68,68,.25);border-radius:.75rem;padding:.75rem 1rem;color:#f87171;font-size:.8rem;font-weight:500;">
            ⚠ Corrige los errores marcados antes de continuar.
        </div>

        <form method="POST" action="{{ route('jugadors.store.ins') }}" style="padding:1.75rem 2rem 2rem;">
        @csrf
        @if(isset($user))    <input type="hidden" name="user_id"    value="{{ $user->id }}"> @endif
        @if(isset($jugador)) <input type="hidden" name="jugador_id" value="{{ $jugador->id }}"> @endif

        {{-- ══════ PASO 1 — Datos del jugador ══════ --}}
        <div class="form-step active">
            <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.25rem;">🏀 Datos del Jugador</p>
            <div class="fields-2">
                <div>
                    <label class="cbt-label">Nombre <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="nameNino" value="{{ old('nameNino', $jugador->nombre ?? '') }}" placeholder="Nombre del jugador/a" required autofocus>
                </div>
                <div>
                    <label class="cbt-label">Apellidos <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="apsNino" value="{{ old('apsNino', $jugador->apellidos ?? '') }}" placeholder="Apellidos" required>
                </div>
                <div>
                    <label class="cbt-label">DNI / NIE del jugador <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="dninino" value="{{ old('dninino', $jugador->dni ?? '') }}" placeholder="Ej: 12345678A" required>
                </div>
                <div>
                    <label class="cbt-label">Fecha de nacimiento <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="date" name="fechaDeNacimiento" value="{{ old('fechaDeNacimiento', $jugador->fechaNacimiento ?? '') }}" required>
                </div>
                <div class="col-2">
                    <label class="cbt-label">Sexo <span style="color:#f97316">*</span></label>
                    <div style="display:flex;gap:.75rem;margin-top:.125rem;">
                        <label><input type="radio" name="sexo" value="masculino" {{ old('sexo',$jugador->sexo??'')==='masculino'?'checked':'' }} required style="display:none;"><div class="rcard">♂ Masculino</div></label>
                        <label><input type="radio" name="sexo" value="femenino"  {{ old('sexo',$jugador->sexo??'')==='femenino' ?'checked':'' }} style="display:none;"><div class="rcard">♀ Femenino</div></label>
                    </div>
                </div>
                <div class="col-2">
                    <label class="cbt-label">Domicilio <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="domicilio" value="{{ old('domicilio', $user->domicilio ?? '') }}" placeholder="Calle, número, piso..." required>
                </div>
                <div>
                    <label class="cbt-label">Localidad <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="localidad" value="{{ old('localidad', $user->localidad ?? '') }}" placeholder="Antequera" required>
                </div>
                <div>
                    <label class="cbt-label">Código postal <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="codigoPostal" value="{{ old('codigoPostal', $user->codigoPostal ?? '') }}" placeholder="29200" required>
                </div>
                <div>
                    <label class="cbt-label">Provincia <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="provincia" value="{{ old('provincia', $user->provincia ?? 'Málaga') }}" placeholder="Málaga" required>
                </div>
                <div>
                    <label class="cbt-label">Email comunicaciones <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="emailComunicaciones" value="{{ old('emailComunicaciones', $user->emailComunicaciones ?? '') }}" placeholder="correo@ejemplo.com" required>
                </div>
                <div>
                    <label class="cbt-label">Teléfono móvil <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="movil" value="{{ old('movil', $user->movil ?? '') }}" placeholder="600 000 000" required>
                </div>
                <div>
                    <label class="cbt-label">Teléfono fijo</label>
                    <input class="cbt-input" type="text" name="fijo" value="{{ old('fijo', $user->fijo ?? '') }}" placeholder="952 000 000">
                </div>
                <div>
                    <label class="cbt-label">Centro escolar <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="centroProcedencia" value="{{ old('centroProcedencia', $jugador->centroProcedencia ?? '') }}" placeholder="Nombre del colegio" required>
                </div>
                <div class="col-2">
                    <label class="cbt-label">Club de procedencia <span style="color:#f97316">*</span></label>
                    <div style="display:flex;flex-wrap:wrap;gap:.75rem;margin-top:.125rem;">
                        @foreach(['cbtorcal'=>'CB Torcal','otroclub'=>'Otro club','nuevaIncorporacion'=>'Nueva incorporación'] as $val=>$lbl)
                        <label><input type="radio" name="cdProcedencia" value="{{ $val }}" {{ old('cdProcedencia',$jugador->cdProcedencia??'')===$val?'checked':'' }} {{ $loop->first?'required':'' }} style="display:none;"><div class="rcard">{{ $lbl }}</div></label>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="step-actions end">
                <button type="button" class="next-step btn-primary">Siguiente →</button>
            </div>
        </div>

        {{-- ══════ PASO 2 — Datos del tutor ══════ --}}
        <div class="form-step">
            <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.25rem;">👤 Datos del Padre / Madre / Tutor</p>
            <div style="display:flex;flex-direction:column;gap:1rem;">
                <div>
                    <label class="cbt-label">Nombre completo <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" placeholder="Nombre y ambos apellidos" required>
                </div>
                <div>
                    <label class="cbt-label">Correo electrónico <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" placeholder="correo@ejemplo.com" required>
                </div>
                <div>
                    <label class="cbt-label">Contraseña (para acceso web) <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="password" name="password" placeholder="Crea una contraseña" required>
                </div>
                <div>
                    <label class="cbt-label">DNI / NIE <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="dni" value="{{ old('dni', $user->dni ?? '') }}" placeholder="Ej: 12345678A" pattern="^([XYZ]?\d{7,8}[A-Za-z])$" required>
                </div>
            </div>
            <div class="step-actions">
                <button type="button" class="prev-step btn-secondary">← Atrás</button>
                <button type="button" class="next-step btn-primary">Siguiente →</button>
            </div>
        </div>

        {{-- ══════ PASO 3 — Declaración de responsabilidad ══════ --}}
        <div class="form-step">
            <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.25rem;">📋 Permisos y declaración de responsabilidad</p>

            <div style="display:flex;flex-direction:column;gap:1.25rem;">
                <div>
                    <label class="cbt-label">D./Dña. (padre/madre/tutor)</label>
                    <input class="cbt-input" type="text" name="nameRes" value="{{ old('nameRes', $user->name ?? '') }}" placeholder="Nombre completo del responsable">
                </div>

                <div style="background:#070d18;border:1px solid #1e293b;border-radius:.875rem;padding:1.125rem;">
                    <p style="color:#64748b;font-size:.78rem;line-height:1.8;margin:0 0 1rem;">
                        Declaro que mi hijo/a <strong style="color:#94a3b8;">no padece ninguna enfermedad, trastorno o patología</strong> que le impida realizar la actividad en la que lo/a inscribo; otorgo mi autorización para que participe en las actividades físico-deportivas durante la temporada 2025/26, en los desplazamientos y competiciones de su categoría en las que participe el Club Baloncesto Torcal de Antequera, así como me hago cargo de toda responsabilidad por las consecuencias de conducta irregular o incumplimiento de normas por parte de mi hijo/a.
                    </p>
                    <label style="display:flex;gap:.75rem;cursor:pointer;">
                        <input type="radio" name="responsabilidad" value="true" {{ old('responsabilidad')==='true'?'checked':'' }} required style="display:none;" class="consent-yes">
                        <div class="rcard" style="width:100%;justify-content:center;">✅ Confirmo haber leído la declaración y la SUSCRIBO en todos sus términos</div>
                    </label>
                </div>
            </div>

            <div class="step-actions">
                <button type="button" class="prev-step btn-secondary">← Atrás</button>
                <button type="button" class="next-step btn-primary">Siguiente →</button>
            </div>
        </div>

        {{-- ══════ PASO 4 — Protección de datos ══════ --}}
        <div class="form-step">
            <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.25rem;">🔒 Cláusula de protección de datos</p>

            {{-- Texto legal --}}
            <div style="background:#070d18;border:1px solid #1e293b;border-radius:.875rem;padding:1.125rem;margin-bottom:1.5rem;max-height:180px;overflow-y:auto;">
                <p style="color:#475569;font-size:.75rem;line-height:1.8;margin:0;">
                    En cumplimiento del Reglamento General de Protección de Datos (UE) 2016/679 y la Ley Orgánica 3/2018, le informamos que los datos facilitados serán tratados por el <strong style="color:#64748b;">CLUB BALONCESTO TORCAL</strong>, CIF G29505054, C/ Infante D. Fernando 32 2ºA, Antequera, con la finalidad de gestionar la inscripción.<br><br>
                    Los datos se conservarán durante los plazos legalmente establecidos. Puede ejercer sus derechos de acceso, rectificación, supresión, portabilidad y oposición escribiendo a <strong style="color:#64748b;">clubbaloncestotorcal@hotmail.com</strong> o ante la AEPD (aepd.es).
                </p>
            </div>

            <div style="display:flex;flex-direction:column;gap:1.25rem;">

                @php
                $consentimientos = [
                    ['name'=>'proteccionDatosRedes',     'label'=>'Publicación de fotos/vídeos en redes sociales, webs, apps y publicaciones del club'],
                    ['name'=>'proteccionDatosTablon',    'label'=>'Publicación de fotos en el tablón de anuncios del club'],
                    ['name'=>'proteccionDatosMaterial',  'label'=>'Realización de material conmemorativo (fosters, álbumes de promoción)'],
                    ['name'=>'proteccionDatosEntidades', 'label'=>'Cesión de datos a entidades como Federaciones de Baloncesto, Ayuntamiento, agencias de viaje en desplazamientos'],
                    ['name'=>'proteccionDatosMedios',    'label'=>'Envío de información sobre actividades y eventos del club por medios electrónicos'],
                ];
                @endphp

                @foreach($consentimientos as $c)
                <div style="background:#070d18;border:1px solid #1e293b;border-radius:.875rem;padding:1rem;">
                    <p style="color:#64748b;font-size:.78rem;line-height:1.6;margin:0 0 .75rem;">{{ $c['label'] }}</p>
                    <div class="consent-group">
                        <label>
                            <input type="radio" name="{{ $c['name'] }}" value="true"  {{ old($c['name'])==='true' ?'checked':'' }} required style="display:none;" class="consent-yes">
                            <div class="rcard">✅ Consiento</div>
                        </label>
                        <label>
                            <input type="radio" name="{{ $c['name'] }}" value="false" {{ old($c['name'])==='false'?'checked':'' }} style="display:none;" class="consent-no">
                            <div class="rcard">❌ No consiento</div>
                        </label>
                    </div>
                </div>
                @endforeach

            </div>

            <div class="step-actions">
                <button type="button" class="prev-step btn-secondary">← Atrás</button>
                <button type="button" class="next-step btn-primary">Siguiente →</button>
            </div>
        </div>

        {{-- ══════ PASO 5 — Equipación (solo nuevos) ══════ --}}
        <div class="form-step">
            <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:.5rem;">👕 Pedido de equipación</p>
            <div style="background:rgba(249,115,22,.06);border:1px solid rgba(249,115,22,.2);border-radius:.875rem;padding:.75rem 1rem;margin-bottom:1.25rem;">
                <p style="color:#fb923c;font-size:.75rem;font-weight:600;margin:0;">⚠ Cumplimentar solo si eres jugador/a de <strong>nueva incorporación</strong></p>
            </div>

            <p style="color:#64748b;font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;margin-bottom:.75rem;">Selecciona las prendas</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1.5rem;">
                @foreach(['camisetaLocal'=>['🏠','Camiseta Local'],'camisetaVisitante'=>['✈️','Camiseta Visitante'],'cubre'=>['🧥','Cubre'],'pantalon'=>['👖','Pantalón']] as $name=>[$icon,$lbl])
                <div>
                    <input type="hidden" name="{{ $name }}" value="0">
                    <input type="checkbox" name="{{ $name }}" value="1" id="cb_{{ $name }}" class="prenda-cb"
                           {{ old($name, $jugador->$name ?? 0) ? 'checked' : '' }}>
                    <label for="cb_{{ $name }}" class="prenda-card">
                        <div class="pcb-dot"></div>
                        <span style="font-size:1.25rem;">{{ $icon }}</span>
                        <span style="color:#94a3b8;font-size:.8rem;font-weight:600;">{{ $lbl }}</span>
                    </label>
                </div>
                @endforeach
            </div>

            <div class="fields-2">
                <div>
                    <label class="cbt-label">Talla camiseta</label>
                    <select name="tallaCamiseta" id="sel_tallaCamiseta" class="cbt-select">
                        <option value="">Seleccionar</option>
                        @foreach(['6','8','10','12','14','XS','S','M','L','XL','2XL','3XL'] as $t)
                        <option value="{{ $t }}" {{ old('tallaCamiseta',$jugador->tallaCamiseta??'')===$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="cbt-label">Talla pantalón</label>
                    <select name="tallaPantalon" id="sel_tallaPantalon" class="cbt-select">
                        <option value="">Seleccionar</option>
                        @foreach(['6','8','10','12','14','XS','S','M','L','XL','2XL','3XL'] as $t)
                        <option value="{{ $t }}" {{ old('tallaPantalon',$jugador->tallaPantalon??'')===$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="cbt-label">Dorsal (0-99)</label>
                    <input class="cbt-input" type="number" name="dorsal" min="0" max="99" placeholder="Ej: 10" value="{{ old('dorsal', $jugador->dorsal ?? '') }}">
                </div>
                <div>
                    <label class="cbt-label">Nombre en camiseta</label>
                    <input class="cbt-input" type="text" name="nameCamiseta" placeholder="EN MAYÚSCULAS" value="{{ old('nameCamiseta', $jugador->nameCamiseta ?? '') }}" style="text-transform:uppercase;">
                </div>
            </div>

            <div class="step-actions">
                <button type="button" class="prev-step btn-secondary">← Atrás</button>
                <button type="button" class="next-step btn-primary">Siguiente →</button>
            </div>
        </div>

        {{-- ══════ PASO 6 — Datos bancarios + confirmación ══════ --}}
        <div class="form-step">
            <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.25rem;">🏦 Datos Bancarios</p>

            <div style="background:#070d18;border:1px solid #1e293b;border-radius:.875rem;padding:1rem 1.25rem;margin-bottom:1.25rem;font-size:.78rem;color:#475569;line-height:1.9;">
                <span style="color:#64748b;font-weight:600;">Acreedor:</span> Club Baloncesto Torcal<br>
                C/ Infante Don Fernando 32, 2ºA · 29200 Antequera (Málaga)
            </div>

            <div style="display:flex;flex-direction:column;gap:1rem;margin-bottom:1rem;">

                {{-- Hermano mayor --}}
                <label style="display:flex;align-items:flex-start;gap:.75rem;cursor:pointer;padding:.875rem 1rem;background:#070d18;border:1px solid #1e293b;border-radius:.875rem;">
                    <input type="checkbox" name="hijoMayor" id="hijoMayor" value="true" {{ old('hijoMayor')==='true'?'checked':'' }} class="cbt-checkbox">
                    <span style="color:#475569;font-size:.78rem;line-height:1.7;">
                        Tengo un hermano/a mayor en el CBT <strong style="color:#64748b;">(aplica descuento de 20€ en el primer recibo)</strong>
                    </span>
                </label>

                <div id="nameHijoMayorWrap" style="display:none;">
                    <label class="cbt-label">Nombre del hermano/a mayor</label>
                    <input class="cbt-input" type="text" name="nameHijoMayor" placeholder="Nombre del hermano/a mayor" value="{{ old('nameHijoMayor') }}">
                </div>

                <div>
                    <label class="cbt-label">Titular de la cuenta <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="titularCuenta" placeholder="Nombre y apellidos del titular" value="{{ old('titularCuenta', $user->titularCuenta ?? '') }}" required>
                </div>
                <div>
                    <label class="cbt-label">IBAN <span style="color:#f97316">*</span></label>
                    <input class="cbt-input" type="text" name="iban" placeholder="ES76 2077 0024 0031 0257 5766" pattern="[A-Z]{2}[0-9]{2}[0-9A-Z]{11,30}" value="{{ old('iban', $user->iban ?? '') }}" required>
                </div>

                <label style="display:flex;align-items:flex-start;gap:.75rem;cursor:pointer;padding:.875rem 1rem;background:#070d18;border:1px solid #1e293b;border-radius:.875rem;">
                    <input type="checkbox" name="consentimientoPago" id="consentimientoPago" value="true" {{ old('consentimientoPago')==='true'?'checked':'' }} class="cbt-checkbox">
                    <span style="color:#475569;font-size:.78rem;line-height:1.7;">
                        He leído y acepto que el pago de cuotas se realizará únicamente mediante domiciliación bancaria.
                        <strong style="color:#64748b;">Será indispensable estar al corriente de las cuotas 2025-26</strong> para renovar la ficha esta temporada.
                    </span>
                </label>

            </div>

            {{-- Confirmación final --}}
            <div style="background:linear-gradient(135deg,rgba(249,115,22,.06),rgba(124,58,237,.06));border:1px solid rgba(249,115,22,.15);border-radius:.875rem;padding:1.25rem;margin-bottom:1.5rem;text-align:center;">
                <p style="color:#94a3b8;font-size:.8rem;line-height:1.7;margin:0;">
                    Revisa que todos los datos son correctos antes de enviar.<br>
                    Recibirás un <strong style="color:#f1f5f9;">correo de confirmación de matrícula</strong>.
                </p>
            </div>

            <div class="step-actions">
                <button type="button" class="prev-step btn-secondary">← Atrás</button>
                <button type="submit" style="display:inline-flex;align-items:center;gap:.625rem;background:linear-gradient(to right,#f97316,#7c3aed);color:#fff;font-weight:800;font-size:.9rem;padding:.75rem 2rem;border-radius:.875rem;border:none;cursor:pointer;box-shadow:0 0 32px rgba(249,115,22,.25);font-family:'Poppins',sans-serif;">
                    ✉ Enviar inscripción
                </button>
            </div>
        </div>

        </form>
    </div>
    <p style="color:#1e293b;font-size:.72rem;margin-top:2rem;">&copy; CB Torcal {{ date('Y') }}</p>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const steps     = document.querySelectorAll('.form-step');
    const bar       = document.getElementById('progress-bar');
    const lbl       = document.getElementById('step-label');
    const globalErr = document.getElementById('form-error-global');
    const dotsWrap  = document.getElementById('step-dots');
    let cur = 0; const total = steps.length;

    for (let i = 0; i < total; i++) {
        const d = document.createElement('div'); d.id = 'dot' + i; dotsWrap.appendChild(d);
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
        globalErr.style.display = 'none';
        updateUI();
        window.scrollTo({top:0, behavior:'smooth'});
    }

    // Sincronizar radio cards visualmente
    function syncRadios(step) {
        step.querySelectorAll('input[type="radio"]').forEach(r => {
            const card = r.nextElementSibling; if (!card || !card.classList.contains('rcard')) return;
            const isYes = r.classList.contains('consent-yes');
            const isNo  = r.classList.contains('consent-no');
            if (r.checked) {
                if (isYes) { card.style.borderColor='#22c55e'; card.style.background='rgba(34,197,94,.07)'; card.style.color='#4ade80'; }
                else if (isNo) { card.style.borderColor='#f87171'; card.style.background='rgba(239,68,68,.07)'; card.style.color='#f87171'; }
                else { card.style.borderColor='#f97316'; card.style.background='rgba(249,115,22,.07)'; card.style.color='#f97316'; }
            } else {
                card.style.borderColor='#1e293b'; card.style.background='#0f172a'; card.style.color='#475569';
            }
        });
    }
    document.querySelectorAll('input[type="radio"]').forEach(r =>
        r.addEventListener('change', () => syncRadios(r.closest('.form-step')))
    );

    function appendErr(parent, msg) {
        const old = parent.querySelector('.err-msg'); if (old) old.remove();
        const d = document.createElement('div'); d.className='err-msg'; d.textContent=msg;
        parent.appendChild(d);
    }

    function validate(idx) {
        const step = steps[idx]; let ok = true; const seen = new Set();
        step.querySelectorAll('.err-msg').forEach(e => e.remove());
        step.querySelectorAll('.cbt-input').forEach(i => i.classList.remove('input-error'));

        step.querySelectorAll('input, select, textarea').forEach(inp => {
            const wrap = inp.closest('div') || inp.parentElement;

            if (inp.type === 'radio' && inp.hasAttribute('required')) {
                if (seen.has(inp.name)) return;
                const grp = step.querySelectorAll(`input[name="${inp.name}"]`);
                if (!Array.from(grp).some(r => r.checked)) {
                    ok = false;
                    const container = inp.closest('[style*="background"]') || inp.closest('.col-2') || wrap;
                    appendErr(container, 'Selecciona una opción');
                }
                seen.add(inp.name); return;
            }
            if (inp.name === 'consentimientoPago' && inp.type === 'checkbox') {
                if (!inp.checked) { ok=false; appendErr(inp.closest('label')||wrap,'Debes aceptar las condiciones'); } return;
            }
            if (inp.type==='radio'||inp.type==='checkbox') return;
            if (inp.hasAttribute('required') && !inp.value.trim()) { ok=false; inp.classList.add('input-error'); appendErr(wrap,'Campo obligatorio'); return; }
            if ((inp.name==='dni'||inp.name==='dninino') && inp.value.trim()) {
                if (!/^([XYZ]?\d{7,8}[A-Za-z])$/i.test(inp.value.trim())) { ok=false; inp.classList.add('input-error'); appendErr(wrap,'DNI o NIE no válido. Ej: 12345678A'); } return;
            }
            if (inp.type==='email' && inp.value.trim()) {
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(inp.value.trim())) { ok=false; inp.classList.add('input-error'); appendErr(wrap,'Correo no válido'); } return;
            }
            if (inp.name==='iban' && inp.value.trim()) {
                if (!/^[A-Z]{2}\d{2}[0-9A-Z]{11,30}$/.test(inp.value.trim().replace(/\s/g,''))) { ok=false; inp.classList.add('input-error'); appendErr(wrap,'IBAN no válido. Ej: ES7620770024003102575766'); }
            }
        });

        if (!ok) globalErr.style.display = 'block';
        return ok;
    }

    document.querySelectorAll('.next-step').forEach(b =>
        b.addEventListener('click', () => { if (validate(cur) && cur < total-1) { cur++; show(cur); } })
    );
    document.querySelectorAll('.prev-step').forEach(b =>
        b.addEventListener('click', () => { if (cur > 0) { cur--; show(cur); } })
    );

    // Hermano mayor toggle
    const cbHijo = document.getElementById('hijoMayor');
    const wrapHijo = document.getElementById('nameHijoMayorWrap');
    if (cbHijo) {
        const toggle = () => wrapHijo.style.display = cbHijo.checked ? 'block' : 'none';
        cbHijo.addEventListener('change', toggle);
        toggle();
    }

    // Selects equipación: deshabilitar según prendas
    function syncSelects() {
        const cb = n => { const el = document.querySelector(`input[type="checkbox"][name="${n}"]`); return el && el.checked; };
        const hasCamiseta = cb('camisetaLocal') || cb('camisetaVisitante') || cb('cubre');
        const sc = document.getElementById('sel_tallaCamiseta');
        const sp = document.getElementById('sel_tallaPantalon');
        if (sc) sc.disabled = !hasCamiseta;
        if (sp) sp.disabled = !cb('pantalon');
    }
    ['camisetaLocal','camisetaVisitante','cubre','pantalon'].forEach(n => {
        const el = document.querySelector(`input[type="checkbox"][name="${n}"]`);
        if (el) el.addEventListener('change', syncSelects);
    });
    syncSelects();

    steps.forEach(s => syncRadios(s));
    show(0);
});
</script>

</x-app>