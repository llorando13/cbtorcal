<x-app title="Home">

{{-- ============================================================
     CB TORCAL — welcome.blade.php  (Tailwind rewrite)
     Paleta: morado #6B21A8 (purple-800) / naranja #F97316 (orange-500)
     ============================================================ --}}

@if(session('mensaje'))
<script>
    window.onload = function() {
        var msg = "{{ session('mensaje') }}";
        if (msg && msg.trim() !== "") { alert(msg); }
    }
</script>
@endif

{{-- ─── NAVBAR ─────────────────────────────────────────────────────── --}}
<x-header></x-header>

{{-- ─── FLASH STATUS ────────────────────────────────────────────────── --}}
@if(session('status'))
<div class="fixed top-20 left-1/2 -translate-x-1/2 z-50 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg text-sm font-medium">
    {{ session('status') }}
</div>
@endif

{{-- ================================================================
     HERO
     ================================================================ --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gray-950">

    {{-- Fondo degradado morado → oscuro --}}
    <div class="absolute inset-0 bg-gradient-to-br from-purple-900 via-gray-950 to-gray-950"></div>

    {{-- Orb decorativo naranja --}}
    <div class="absolute -top-32 -right-32 w-[600px] h-[600px] rounded-full bg-orange-500/10 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 -left-20 w-[400px] h-[400px] rounded-full bg-purple-700/20 blur-3xl pointer-events-none"></div>

    {{-- Patrón de puntos sutil --}}
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image:radial-gradient(#fff 1px,transparent 1px);background-size:32px 32px;"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-6 text-center py-32">

        {{-- Logo --}}
        <div class="flex justify-center mb-8">
            <img src="{{ asset('css/img/Logo_GOD.png') }}"
                 alt="Logo CB Torcal"
                 class="h-24 w-auto drop-shadow-[0_0_24px_rgba(249,115,22,0.4)]">
        </div>

        {{-- Badge --}}
        <span class="inline-flex items-center gap-2 bg-orange-500/10 border border-orange-500/30 text-orange-400 text-xs font-semibold uppercase tracking-widest px-4 py-1.5 rounded-full mb-6">
            🏀 Club Baloncesto Torcal
        </span>

        <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-6">
            Bienvenidos a<br>
            <span class="bg-gradient-to-r from-orange-400 to-purple-400 bg-clip-text text-transparent">
                CB TORCAL
            </span>
        </h1>

        <p class="text-gray-300 text-lg md:text-xl max-w-2xl mx-auto mb-12 leading-relaxed">
            Haz todos tus trámites de forma fácil y rápida.<br>
            Conoce al club, sigue a tu equipo y disfruta del baloncesto con nosotros.
        </p>

        {{-- CTAs --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('jugadors.validar.ins') }}"
               class="group inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-400 text-white font-bold px-8 py-4 rounded-2xl shadow-[0_0_32px_rgba(249,115,22,0.35)] hover:shadow-[0_0_48px_rgba(249,115,22,0.55)] transition-all duration-300 text-lg">
                Inscripciones 2025-26
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="{{ route('store.index') }}"
               class="inline-flex items-center gap-2 bg-white/5 hover:bg-white/10 border border-white/20 hover:border-purple-400/50 text-white font-semibold px-8 py-4 rounded-2xl transition-all duration-300 text-lg backdrop-blur-sm">
                🛍️ Tienda Online
            </a>
        </div>

        {{-- Scroll hint --}}
        <div class="mt-20 flex justify-center animate-bounce">
            <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>
</section>


{{-- ================================================================
     STATS / HIGHLIGHTS (3 tarjetas)
     ================================================================ --}}
<section class="bg-gray-950 py-16 px-6">
    <div class="max-w-5xl mx-auto grid grid-cols-1 sm:grid-cols-3 gap-6">

        <div class="group bg-gray-900/60 border border-gray-800 hover:border-orange-500/40 rounded-2xl p-8 text-center transition-all duration-300 hover:-translate-y-1">
            <div class="text-4xl font-black text-orange-400 mb-2">+20</div>
            <div class="text-gray-400 text-sm font-medium uppercase tracking-wider">Años de historia</div>
        </div>

        <div class="group bg-gray-900/60 border border-gray-800 hover:border-purple-500/40 rounded-2xl p-8 text-center transition-all duration-300 hover:-translate-y-1">
            <div class="text-4xl font-black text-purple-400 mb-2">🏆</div>
            <div class="text-gray-400 text-sm font-medium uppercase tracking-wider">Competición oficial</div>
        </div>

        <div class="group bg-gray-900/60 border border-gray-800 hover:border-orange-500/40 rounded-2xl p-8 text-center transition-all duration-300 hover:-translate-y-1">
            <div class="text-4xl font-black text-orange-400 mb-2">🤝</div>
            <div class="text-gray-400 text-sm font-medium uppercase tracking-wider">Familia Torcal</div>
        </div>

    </div>
</section>


{{-- ================================================================
     CARRUSEL (se mantiene el componente existente, envuelto en dark)
     ================================================================ --}}
<section class="bg-gray-950 py-4 pb-16 px-6">
    <div class="max-w-5xl mx-auto">
        <x-carrousel :imagenes="$imagenes" />
    </div>
</section>


{{-- ================================================================
     EQUIPOS
     ================================================================ --}}
<section class="bg-gray-900 py-20 px-6" id="equipos">
    <div class="max-w-5xl mx-auto">

        <div class="text-center mb-12">
            <span class="text-orange-400 text-sm font-semibold uppercase tracking-widest">Nuestros equipos</span>
            <h2 class="text-3xl md:text-4xl font-black text-white mt-2">Horarios por Equipo</h2>
            <p class="text-gray-400 mt-3">Haz clic en tu equipo para ver el horario de entrenamientos</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach ($equipos as $e)
            <a href="{{ route('equipo.ver', ['id' => $e->id]) }}"
               class="group equipo-card relative bg-gray-800/60 border border-gray-700 hover:border-orange-500/60 rounded-2xl p-5 text-center transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_8px_32px_rgba(249,115,22,0.15)]">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <span class="text-white font-black text-sm">{{ strtoupper(substr($e->apodo, 0, 2)) }}</span>
                </div>
                <p class="text-white font-semibold text-sm group-hover:text-orange-400 transition-colors">{{ $e->apodo }}</p>
                <p class="text-gray-500 text-xs mt-1 uppercase tracking-wider">{{ $e->genero }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Modal horario equipo seleccionado --}}
@if(isset($equipoSeleccionado))
<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm" id="modal-equipo">
    <div class="bg-gray-900 border border-gray-700 rounded-3xl p-8 max-w-md w-full mx-4 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-black text-white">
                Horario — <span class="text-orange-400">{{ $equipoSeleccionado->apodo }}</span>
            </h3>
            <a href="{{ route('inicio') }}" class="text-gray-500 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>
        </div>
        <ul class="space-y-3">
            @foreach ($horarios as $h)
            <li class="flex items-center justify-between bg-gray-800/60 border border-gray-700 rounded-xl px-4 py-3">
                <span class="text-gray-300 font-medium">{{ $h->dia }}</span>
                <span class="text-orange-400 font-semibold text-sm">
                    {{ \Carbon\Carbon::parse($h->hora_entrada)->format('H:i') }}h –
                    {{ \Carbon\Carbon::parse($h->hora_salida)->format('H:i') }}h
                </span>
            </li>
            @endforeach
        </ul>
    </div>
</div>
@endif


{{-- ================================================================
     PATROCINADORES — carousel de grupos de 3
     ================================================================ --}}
<section style="background:#030712;padding:5rem 1.5rem;font-family:'Poppins',sans-serif;">
    <div style="max-width:860px;margin:0 auto;">

        {{-- Cabecera --}}
        <div style="text-align:center;margin-bottom:3rem;">
            <span style="color:#a78bfa;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;">Gracias a ellos</span>
            <h2 style="color:#f1f5f9;font-size:1.875rem;font-weight:800;margin:.375rem 0 0;letter-spacing:-.02em;">Nuestros Patrocinadores</h2>
        </div>

        {{-- Viewport del carousel --}}
        <div style="position:relative;overflow:hidden;" id="sp-viewport">

            {{-- Slides — cada uno tiene 3 logos --}}
            <div id="sp-track" style="display:flex;transition:transform .6s cubic-bezier(.4,0,.2,1);">

                {{-- Slide 1 --}}
                <div class="sp-slide" style="min-width:100%;display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;padding:0 .25rem;">
                    <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:2rem 1.5rem;display:flex;align-items:center;justify-content:center;min-height:120px;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                        <img src="{{ asset('css/img/patrocinadores/diputacion.png') }}" alt="Diputación" style="max-height:70px;max-width:100%;object-fit:contain;filter:grayscale(1) brightness(1.4);transition:filter .2s;" onmouseover="this.style.filter='grayscale(0) brightness(1)'" onmouseout="this.style.filter='grayscale(1) brightness(1.4)'">
                    </div>
                    <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:2rem 1.5rem;display:flex;align-items:center;justify-content:center;min-height:120px;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                        <img src="{{ asset('css/img/patrocinadores/moral.png') }}" alt="Moral" style="max-height:70px;max-width:100%;object-fit:contain;filter:grayscale(1) brightness(1.4);transition:filter .2s;" onmouseover="this.style.filter='grayscale(0) brightness(1)'" onmouseout="this.style.filter='grayscale(1) brightness(1.4)'">
                    </div>
                    <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:2rem 1.5rem;display:flex;align-items:center;justify-content:center;min-height:120px;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                        <img src="{{ asset('css/img/patrocinadores/torres.png') }}" alt="Torres" style="max-height:70px;max-width:100%;object-fit:contain;filter:grayscale(1) brightness(1.4);transition:filter .2s;" onmouseover="this.style.filter='grayscale(0) brightness(1)'" onmouseout="this.style.filter='grayscale(1) brightness(1.4)'">
                    </div>
                </div>

                {{-- Slide 2 --}}
                <div class="sp-slide" style="min-width:100%;display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;padding:0 .25rem;">
                    <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:2rem 1.5rem;display:flex;align-items:center;justify-content:center;min-height:120px;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                        <img src="{{ asset('css/img/patrocinadores/2019_cammia-es.png') }}" alt="Cammia" style="max-height:70px;max-width:100%;object-fit:contain;filter:grayscale(1) brightness(1.4);transition:filter .2s;" onmouseover="this.style.filter='grayscale(0) brightness(1)'" onmouseout="this.style.filter='grayscale(1) brightness(1.4)'">
                    </div>
                    <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:2rem 1.5rem;display:flex;align-items:center;justify-content:center;min-height:120px;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                        <img src="{{ asset('css/img/patrocinadores/TierraDeMaestros.jpg') }}" alt="Tierra de Maestros" style="max-height:70px;max-width:100%;object-fit:contain;filter:grayscale(1) brightness(1.4);transition:filter .2s;" onmouseover="this.style.filter='grayscale(0) brightness(1)'" onmouseout="this.style.filter='grayscale(1) brightness(1.4)'">
                    </div>
                    <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:2rem 1.5rem;display:flex;align-items:center;justify-content:center;min-height:120px;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                        <img src="{{ asset('css/img/patrocinadores/ayuntamiento.png') }}" alt="Ayuntamiento" style="max-height:70px;max-width:100%;object-fit:contain;filter:grayscale(1) brightness(1.4);transition:filter .2s;" onmouseover="this.style.filter='grayscale(0) brightness(1)'" onmouseout="this.style.filter='grayscale(1) brightness(1.4)'">
                    </div>
                </div>

                {{-- Slide 3 --}}
                <div class="sp-slide" style="min-width:100%;display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;padding:0 .25rem;">
                    <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:2rem 1.5rem;display:flex;align-items:center;justify-content:center;min-height:120px;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                        <img src="{{ asset('css/img/patrocinadores/ClinidentLogo.jpg') }}" alt="Clinident" style="max-height:70px;max-width:100%;object-fit:contain;filter:grayscale(1) brightness(1.4);transition:filter .2s;" onmouseover="this.style.filter='grayscale(0) brightness(1)'" onmouseout="this.style.filter='grayscale(1) brightness(1.4)'">
                    </div>
                    <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:2rem 1.5rem;display:flex;align-items:center;justify-content:center;min-height:120px;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                        <img src="{{ asset('css/img/patrocinadores/FertinagroBlanco.jpg') }}" alt="Fertinagro" style="max-height:70px;max-width:100%;object-fit:contain;filter:grayscale(1) brightness(1.4);transition:filter .2s;" onmouseover="this.style.filter='grayscale(0) brightness(1)'" onmouseout="this.style.filter='grayscale(1) brightness(1.4)'">
                    </div>
                    <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:2rem 1.5rem;display:flex;align-items:center;justify-content:center;min-height:120px;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                        <img src="{{ asset('css/img/patrocinadores/nacex.png') }}" alt="Nacex" style="max-height:70px;max-width:100%;object-fit:contain;filter:grayscale(1) brightness(1.4);transition:filter .2s;" onmouseover="this.style.filter='grayscale(0) brightness(1)'" onmouseout="this.style.filter='grayscale(1) brightness(1.4)'">
                    </div>
                </div>

                {{-- Slide 4 --}}
                <div class="sp-slide" style="min-width:100%;display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;padding:0 .25rem;">
                    <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:2rem 1.5rem;display:flex;align-items:center;justify-content:center;min-height:120px;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                        <img src="{{ asset('css/img/patrocinadores/Padepan.jpg') }}" alt="Padepan" style="max-height:70px;max-width:100%;object-fit:contain;filter:grayscale(1) brightness(1.4);transition:filter .2s;" onmouseover="this.style.filter='grayscale(0) brightness(1)'" onmouseout="this.style.filter='grayscale(1) brightness(1.4)'">
                    </div>
                    <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:2rem 1.5rem;display:flex;align-items:center;justify-content:center;min-height:120px;transition:border-color .2s;" onmouseover="this.style.borderColor='rgba(249,115,22,.3)'" onmouseout="this.style.borderColor='#1e293b'">
                        <img src="{{ asset('css/img/patrocinadores/InmoTorcal.jpg') }}" alt="InmoTorcal" style="max-height:70px;max-width:100%;object-fit:contain;filter:grayscale(1) brightness(1.4);transition:filter .2s;" onmouseover="this.style.filter='grayscale(0) brightness(1)'" onmouseout="this.style.filter='grayscale(1) brightness(1.4)'">
                    </div>
                    {{-- celda vacía para mantener el grid de 3 --}}
                    <div style="background:transparent;border:1px solid transparent;border-radius:1.25rem;min-height:120px;"></div>
                </div>

            </div>{{-- /track --}}
        </div>{{-- /viewport --}}

        {{-- Controles: dots + flechas --}}
        <div style="display:flex;align-items:center;justify-content:center;gap:1.5rem;margin-top:2rem;">
            <button id="sp-prev" onclick="spMove(-1)"
                style="width:36px;height:36px;border-radius:50%;background:#0a0f1a;border:1px solid #1e293b;color:#64748b;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center;transition:all .15s;font-family:'Poppins',sans-serif;"
                onmouseover="this.style.borderColor='#f97316';this.style.color='#f97316';"
                onmouseout="this.style.borderColor='#1e293b';this.style.color='#64748b';">‹</button>

            <div id="sp-dots" style="display:flex;gap:.5rem;"></div>

            <button id="sp-next" onclick="spMove(1)"
                style="width:36px;height:36px;border-radius:50%;background:#0a0f1a;border:1px solid #1e293b;color:#64748b;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center;transition:all .15s;font-family:'Poppins',sans-serif;"
                onmouseover="this.style.borderColor='#f97316';this.style.color='#f97316';"
                onmouseout="this.style.borderColor='#1e293b';this.style.color='#64748b';">›</button>
        </div>

    </div>
</section>

<script>
(function() {
    const track    = document.getElementById('sp-track');
    const dotsWrap = document.getElementById('sp-dots');
    const slides   = document.querySelectorAll('.sp-slide');
    const total    = slides.length;
    let cur = 0, timer;

    // Crear dots
    slides.forEach((_, i) => {
        const d = document.createElement('div');
        d.style.cssText = 'width:8px;height:8px;border-radius:999px;background:#1e293b;cursor:pointer;transition:all .3s;';
        d.addEventListener('click', () => goTo(i));
        dotsWrap.appendChild(d);
    });

    function updateDots() {
        dotsWrap.querySelectorAll('div').forEach((d, i) => {
            if (i === cur) { d.style.width='22px'; d.style.background='#f97316'; }
            else           { d.style.width='8px';  d.style.background='#1e293b'; }
        });
    }

    function goTo(idx) {
        cur = (idx + total) % total;
        track.style.transform = `translateX(-${cur * 100}%)`;
        updateDots();
        resetTimer();
    }

    window.spMove = (dir) => goTo(cur + dir);

    function resetTimer() {
        clearInterval(timer);
        timer = setInterval(() => goTo(cur + 1), 3500);
    }

    // Pausar al hover
    document.getElementById('sp-viewport').addEventListener('mouseenter', () => clearInterval(timer));
    document.getElementById('sp-viewport').addEventListener('mouseleave', resetTimer);

    updateDots();
    resetTimer();
})();
</script>


{{-- ================================================================
     REDES SOCIALES
     ================================================================ --}}
<section class="bg-gray-900 py-20 px-6">
    <div class="max-w-2xl mx-auto text-center">
        <h2 class="text-3xl font-black text-white mb-3">Síguenos en redes</h2>
        <p class="text-gray-400 mb-10">Mantente al día con noticias, resultados y el día a día del club</p>

        <div class="flex justify-center gap-5">
            <a href="https://www.facebook.com/clubbaloncestotorcal/?locale=es_ES" target="_blank" rel="noopener"
               class="group flex items-center gap-3 bg-gray-800/60 border border-gray-700 hover:border-blue-500/60 hover:bg-blue-500/10 rounded-2xl px-6 py-4 transition-all duration-300">
                <i class="fab fa-facebook-f text-blue-400 text-xl"></i>
                <span class="text-white font-semibold">Facebook</span>
            </a>
            <a href="https://www.instagram.com/clubbaloncestotorcal/?hl=es" target="_blank" rel="noopener"
               class="group flex items-center gap-3 bg-gray-800/60 border border-gray-700 hover:border-pink-500/60 hover:bg-pink-500/10 rounded-2xl px-6 py-4 transition-all duration-300">
                <i class="fab fa-instagram text-pink-400 text-xl"></i>
                <span class="text-white font-semibold">Instagram</span>
            </a>
            <a href="https://twitter.com/CBTorcal" target="_blank" rel="noopener"
               class="group flex items-center gap-3 bg-gray-800/60 border border-gray-700 hover:border-gray-400/60 hover:bg-white/5 rounded-2xl px-6 py-4 transition-all duration-300">
                <i class="fab fa-x-twitter text-gray-300 text-xl"></i>
                <span class="text-white font-semibold">X (Twitter)</span>
            </a>
        </div>
    </div>
</section>


{{-- ================================================================
     CTA FINAL
     ================================================================ --}}
<section class="relative bg-gray-950 py-24 px-6 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-purple-900/30 via-transparent to-orange-900/20"></div>
    <div class="relative z-10 max-w-3xl mx-auto text-center">
        <h2 class="text-4xl md:text-5xl font-black text-white mb-4">
            ¿Listo para unirte<br>
            <span class="text-orange-400">a la familia?</span>
        </h2>
        <p class="text-gray-400 text-lg mb-10">Temporada 2025-2026 — Inscripciones abiertas</p>
        <a href="{{ route('jugadors.validar.ins') }}"
           class="inline-flex items-center gap-3 bg-gradient-to-r from-orange-500 to-purple-600 hover:from-orange-400 hover:to-purple-500 text-white font-black text-lg px-10 py-5 rounded-2xl shadow-[0_0_48px_rgba(249,115,22,0.3)] hover:shadow-[0_0_64px_rgba(249,115,22,0.5)] transition-all duration-300">
            Inscríbete ahora
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>
</section>


{{-- ================================================================
     FOOTER
     ================================================================ --}}
<footer class="bg-gray-950 border-t border-gray-800 py-12 px-6">
    <div class="max-w-5xl mx-auto flex flex-col md:flex-row items-center justify-between gap-8">

        {{-- Logo + copy --}}
        <div class="flex flex-col items-center md:items-start gap-3">
            <img src="{{ asset('css/img/RRSS9.jpg') }}" alt="Logo CB Torcal" class="h-14 w-auto rounded-xl">
            <p class="text-gray-500 text-sm">Página oficial &copy; CB TORCAL {{ date('Y') }}</p>
        </div>

        {{-- Legal links --}}
        <div class="flex flex-wrap justify-center md:justify-end gap-x-6 gap-y-2 text-sm">
            <a href="{{ route('aviso_legal') }}"  class="text-gray-500 hover:text-orange-400 transition-colors">Aviso Legal</a>
            <a href="{{ route('privacidad') }}"   class="text-gray-500 hover:text-orange-400 transition-colors">Privacidad</a>
            <a href="{{ route('cookeis') }}"      class="text-gray-500 hover:text-orange-400 transition-colors">Cookies</a>
        </div>
    </div>
</footer>

{{-- ================================================================
     ASSETS EXTERNOS (Font Awesome + Google Fonts)
     ================================================================ --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;900&display=swap" rel="stylesheet">

{{-- ================================================================
     ESTILOS INLINE — sólo lo que Tailwind no cubre
     (slider infinito de patrocinadores)
     ================================================================ --}}
<style>
    body { font-family: 'Poppins', sans-serif; }

    /* Smooth scroll */
    html { scroll-behavior: smooth; }
</style>

{{-- ================================================================
     JS — IntersectionObserver para animación de equipos
     ================================================================ --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".equipo-card");
    const obs = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";
                }, i * 60);
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    cards.forEach(card => {
        card.style.opacity = "0";
        card.style.transform = "translateY(20px)";
        card.style.transition = "opacity 0.4s ease, transform 0.4s ease";
        obs.observe(card);
    });
});
</script>

</x-app>