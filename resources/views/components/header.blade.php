{{-- resources/views/components/header.blade.php --}}
<style>
    .cbt-nav a, .cbt-nav button {
        color: #94a3b8; font-size: .875rem; font-weight: 500;
        font-family: 'Poppins', sans-serif; text-decoration: none;
        padding: .375rem .875rem; border-radius: .625rem;
        transition: background .15s, color .15s;
        background: none; border: none; cursor: pointer; white-space: nowrap;
    }
    .cbt-nav a:hover, .cbt-nav button:hover { background: rgba(255,255,255,.06); color: #f1f5f9; }
    .cbt-nav-desktop { display: flex !important; }
    #cbt-hamburger { display: none !important; }
    #cbt-mobile-menu { display: none; }
    @media (max-width: 768px) {
        .cbt-nav-desktop { display: none !important; }
        #cbt-hamburger { display: flex !important; }
        #cbt-mobile-menu.open { display: flex; }
    }
</style>

<header style="position:sticky;top:0;z-index:100;width:100%;background:rgba(3,7,18,.88);border-bottom:1px solid rgba(255,255,255,.06);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);font-family:'Poppins',sans-serif;">
    <div style="max-width:1200px;margin:0 auto;padding:0 1.25rem;height:60px;display:flex;align-items:center;justify-content:space-between;gap:1rem;">

        {{-- Logo --}}
        @php
            $homeUrl = auth()->check()
                ? (auth()->user()->hasRole('admin') ? route('admin-inicio')
                    : (auth()->user()->hasRole('familiar') ? route('familiar.index', ['equipo_id' => auth()->user()->equipo_id])
                        : (auth()->user()->rol === 'entrenador' ? route('entrenador.index', ['equipo_id' => auth()->user()->equipo_id])
                            : route('inicio'))))
                : route('inicio');
        @endphp
        <a href="{{ $homeUrl }}" style="display:flex;align-items:center;gap:.625rem;text-decoration:none;flex-shrink:0;">
            <img src="{{ asset('css/img/Logo_GOD.png') }}" alt="Logo" style="height:34px;width:auto;filter:drop-shadow(0 0 8px rgba(249,115,22,.35));">
            <span style="font-weight:800;font-size:1.05rem;letter-spacing:-.01em;line-height:1;">
                <span style="color:#fff;">CB</span><span style="color:#f97316;">TORCAL</span>
            </span>
        </a>

        {{-- Nav desktop --}}
        <nav class="cbt-nav cbt-nav-desktop" style="align-items:center;gap:.125rem;">
            @auth
                <a href="{{ $homeUrl }}">Inicio</a>
                <a href="{{ route('perfil', ['user' => auth()->user()->id]) }}">Perfil</a>
            @else
                <a href="{{ route('inicio') }}">Inicio</a>
            @endauth
            <a href="{{ route('contacto') }}">Contacto</a>
            <a href="{{ route('store.index') }}" style="display:inline-flex;align-items:center;gap:.375rem;">
                🛍️ Tienda
                @php $cartCount = count(session('cart', [])); @endphp
                @if($cartCount > 0)
                    <span style="background:#f97316;color:#fff;font-size:.65rem;font-weight:700;padding:.1rem .45rem;border-radius:999px;line-height:1.4;">{{ $cartCount }}</span>
                @endif
            </a>
        </nav>

        {{-- Acciones derecha --}}
        <div style="display:flex;align-items:center;gap:.625rem;flex-shrink:0;">

            <a href="{{ route('cart.show') }}"
               style="display:flex;align-items:center;gap:.375rem;color:#64748b;font-size:.8rem;font-weight:600;text-decoration:none;padding:.35rem .75rem;border-radius:.625rem;border:1px solid #1e293b;background:#0a0f1a;transition:all .15s;">
                🛒
                @if($cartCount > 0)
                    <span style="color:#f97316;font-weight:700;">{{ $cartCount }}</span>
                @endif
            </a>

            @auth
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" style="color:#64748b;font-size:.8rem;font-weight:500;font-family:'Poppins',sans-serif;padding:.375rem .875rem;border-radius:.625rem;background:transparent;border:1px solid #1e293b;cursor:pointer;transition:all .15s;">
                        Salir
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   style="color:#fff;font-size:.8rem;font-weight:700;font-family:'Poppins',sans-serif;padding:.4rem 1.25rem;border-radius:.625rem;background:#f97316;text-decoration:none;">
                    Entrar
                </a>
            @endauth

            <button id="cbt-hamburger" onclick="document.getElementById('cbt-mobile-menu').classList.toggle('open')"
                style="align-items:center;justify-content:center;width:36px;height:36px;border-radius:.625rem;background:#0a0f1a;border:1px solid #1e293b;cursor:pointer;color:#94a3b8;font-size:1.1rem;">
                ☰
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="cbt-mobile-menu" style="flex-direction:column;border-top:1px solid #1e293b;background:#030712;padding:.75rem 1.25rem 1rem;">
        <nav class="cbt-nav" style="display:flex;flex-direction:column;gap:.125rem;">
            <a href="{{ $homeUrl }}">Inicio</a>
            @auth
                <a href="{{ route('perfil', ['user' => auth()->user()->id]) }}">Perfil</a>
            @endauth
            <a href="{{ route('contacto') }}">Contacto</a>
            <a href="{{ route('store.index') }}">🛍️ Tienda</a>
            <a href="{{ route('cart.show') }}">🛒 Carrito</a>
            <div style="margin-top:.5rem;padding-top:.75rem;border-top:1px solid #1e293b;">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="color:#f87171;font-size:.875rem;font-weight:500;font-family:'Poppins',sans-serif;background:none;border:none;cursor:pointer;padding:.375rem .875rem;">
                            Cerrar sesión
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" style="color:#f97316;font-weight:600;text-decoration:none;padding:.375rem .875rem;display:inline-block;">Entrar →</a>
                @endauth
            </div>
        </nav>
    </div>
</header>