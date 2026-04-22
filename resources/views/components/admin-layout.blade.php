{{-- resources/views/components/admin-layout.blade.php
     Layout compartido para todas las vistas admin.
     Uso: <x-admin-layout title="Usuarios"> ... </x-admin-layout>
--}}
@props(['title' => 'Admin'])
<x-app title="{{ $title }}">

<style>
* { box-sizing: border-box; }

/* ── Sidebar ── */
.adm-sidebar {
    position: fixed; top: 0; left: 0; bottom: 0;
    width: 220px; background: #070d18;
    border-right: 1px solid #1e293b;
    display: flex; flex-direction: column;
    z-index: 50; overflow-y: auto;
    font-family: 'Poppins', sans-serif;
}
.adm-sidebar-logo {
    display: flex; align-items: center; gap: .625rem;
    padding: 1.25rem 1.25rem 1rem;
    border-bottom: 1px solid #1e293b;
    text-decoration: none; flex-shrink: 0;
}
.adm-sidebar-logo img { height: 30px; width: auto; filter: drop-shadow(0 0 6px rgba(249,115,22,.4)); }
.adm-sidebar-logo span { font-weight: 800; font-size: .95rem; line-height: 1; }
.adm-sidebar-logo .cb { color: #fff; }
.adm-sidebar-logo .torcal { color: #f97316; }

.adm-nav-section { padding: .75rem .75rem .25rem; color: #334155; font-size: .6rem; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; }

.adm-nav-link {
    display: flex; align-items: center; gap: .625rem;
    padding: .5rem .875rem; margin: .125rem .5rem;
    border-radius: .625rem; color: #64748b;
    font-size: .8rem; font-weight: 500;
    text-decoration: none; transition: all .15s;
}
.adm-nav-link:hover { background: rgba(255,255,255,.04); color: #f1f5f9; }
.adm-nav-link.active { background: rgba(249,115,22,.08); color: #f97316; }
.adm-nav-link .icon { font-size: .9rem; width: 18px; text-align: center; flex-shrink: 0; }

.adm-sidebar-footer {
    margin-top: auto; padding: 1rem .75rem;
    border-top: 1px solid #1e293b;
}

/* ── Main ── */
.adm-main {
    margin-left: 220px;
    min-height: 100vh;
    background: #030712;
    font-family: 'Poppins', sans-serif;
}
.adm-topbar {
    height: 56px; background: rgba(3,7,18,.9);
    border-bottom: 1px solid #1e293b;
    backdrop-filter: blur(12px);
    display: flex; align-items: center;
    justify-content: space-between;
    padding: 0 1.75rem; position: sticky; top: 0; z-index: 40;
}
.adm-content { padding: 2rem 1.75rem; }

/* ── Utilidades comunes ── */
.adm-card {
    background: #0a0f1a; border: 1px solid #1e293b;
    border-radius: 1.25rem; overflow: hidden;
}
.adm-card-header {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 1rem;
    padding: 1.25rem 1.5rem; border-bottom: 1px solid #1e293b;
}
.adm-input {
    background: #070d18; border: 1.5px solid #1e293b; border-radius: .75rem;
    padding: .5rem 1rem; color: #f1f5f9; font-size: .8rem;
    font-family: 'Poppins', sans-serif; outline: none;
    transition: border-color .2s; -webkit-appearance: none;
}
.adm-input::placeholder { color: #334155; }
.adm-input:focus { border-color: rgba(249,115,22,.5); }
.adm-select {
    background: #070d18; border: 1.5px solid #1e293b; border-radius: .75rem;
    padding: .5rem 1rem; color: #f1f5f9; font-size: .8rem;
    font-family: 'Poppins', sans-serif; outline: none;
    appearance: none; -webkit-appearance: none; cursor: pointer;
}
.adm-select:focus { border-color: rgba(249,115,22,.5); }
.adm-btn {
    display: inline-flex; align-items: center; gap: .375rem;
    background: #f97316; color: #fff; font-weight: 700; font-size: .8rem;
    font-family: 'Poppins', sans-serif; border: none; border-radius: .75rem;
    padding: .5rem 1.125rem; cursor: pointer; text-decoration: none;
    transition: background .15s; white-space: nowrap;
}
.adm-btn:hover { background: #ea6c0b; }
.adm-btn.secondary {
    background: #0f172a; color: #64748b; border: 1px solid #1e293b;
}
.adm-btn.secondary:hover { background: #1e293b; color: #94a3b8; }
.adm-btn.danger { background: rgba(239,68,68,.1); color: #f87171; border: 1px solid rgba(239,68,68,.2); }
.adm-btn.danger:hover { background: rgba(239,68,68,.2); }
.adm-btn.green { background: rgba(34,197,94,.1); color: #4ade80; border: 1px solid rgba(34,197,94,.2); }
.adm-btn.green:hover { background: rgba(34,197,94,.2); }

/* ── Tabla ── */
.adm-table-wrap { overflow-x: auto; }
.adm-table { width: 100%; border-collapse: collapse; font-size: .8rem; }
.adm-table thead tr { border-bottom: 1px solid #1e293b; }
.adm-table th { color: #334155; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; padding: .75rem 1rem; text-align: left; white-space: nowrap; }
.adm-table td { color: #94a3b8; padding: .75rem 1rem; border-bottom: 1px solid #0f172a; white-space: nowrap; }
.adm-table tbody tr:hover td { background: rgba(255,255,255,.015); color: #f1f5f9; }
.adm-table tbody tr:last-child td { border-bottom: none; }

/* ── Badge ── */
.adm-badge { display: inline-flex; align-items: center; font-size: .65rem; font-weight: 700; padding: .2rem .6rem; border-radius: 999px; }
.adm-badge.orange { background: rgba(249,115,22,.1); color: #f97316; }
.adm-badge.purple { background: rgba(124,58,237,.1); color: #a78bfa; }
.adm-badge.green  { background: rgba(34,197,94,.1);  color: #4ade80; }
.adm-badge.red    { background: rgba(239,68,68,.1);  color: #f87171; }
.adm-badge.gray   { background: rgba(100,116,139,.1); color: #64748b; }

/* ── Paginación ── */
.adm-pagination { display: flex; align-items: center; gap: .5rem; padding: 1rem 1.5rem; border-top: 1px solid #1e293b; }
.adm-page-btn { display: inline-flex; align-items: center; gap: .25rem; background: #0f172a; border: 1px solid #1e293b; color: #64748b; font-size: .78rem; font-weight: 500; font-family: 'Poppins', sans-serif; padding: .375rem .875rem; border-radius: .625rem; cursor: pointer; text-decoration: none; transition: all .15s; }
.adm-page-btn:hover { border-color: #334155; color: #94a3b8; }

/* ── Flash ── */
.adm-flash { display: flex; align-items: center; gap: .5rem; padding: .75rem 1rem; border-radius: .875rem; font-size: .8rem; font-weight: 500; margin-bottom: 1.25rem; }
.adm-flash.success { background: rgba(34,197,94,.08); border: 1px solid rgba(34,197,94,.2); color: #4ade80; }
.adm-flash.error   { background: rgba(239,68,68,.08); border: 1px solid rgba(239,68,68,.2); color: #f87171; }

/* ── Forms admin ── */
.adm-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
.adm-form-group { display: flex; flex-direction: column; gap: .375rem; }
.adm-form-group.full { grid-column: span 2; }
.adm-label { color: #64748b; font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .07em; }
.adm-form-input {
    background: #070d18; border: 1.5px solid #1e293b; border-radius: .75rem;
    padding: .625rem 1rem; color: #f1f5f9; font-size: .875rem;
    font-family: 'Poppins', sans-serif; outline: none; transition: border-color .2s;
    -webkit-appearance: none; appearance: none;
}
.adm-form-input::placeholder { color: #334155; }
.adm-form-input:focus { border-color: rgba(249,115,22,.5); box-shadow: 0 0 0 3px rgba(249,115,22,.08); }
.adm-form-error { color: #f87171; font-size: .72rem; }
@media(max-width:640px){
    .adm-sidebar { display: none; }
    .adm-main { margin-left: 0; }
    .adm-form-grid { grid-template-columns: 1fr; }
    .adm-form-group.full { grid-column: span 1; }
}
</style>

<div class="adm-sidebar">
    {{-- Logo --}}
    <a href="{{ route('admin-inicio') }}" class="adm-sidebar-logo">
        <img src="{{ asset('css/img/Logo_GOD.png') }}" alt="Logo">
        <span><span class="cb">CB</span><span class="torcal">TORCAL</span></span>
    </a>

    {{-- Nav según rol --}}
    @auth
    @if(auth()->user()->hasRole('admin'))
        <div class="adm-nav-section">General</div>
        <a href="{{ route('admin-inicio') }}"          class="adm-nav-link {{ request()->routeIs('admin-inicio') ? 'active' : '' }}"><span class="icon">🏠</span> Inicio</a>
        <a href="{{ route('admin-users') }}"           class="adm-nav-link {{ request()->routeIs('admin-users') ? 'active' : '' }}"><span class="icon">👤</span> Usuarios</a>
        <a href="{{ route('admin-jugadores') }}"       class="adm-nav-link {{ request()->routeIs('admin-jugadores') ? 'active' : '' }}"><span class="icon">🏀</span> Jugadores</a>
        <a href="{{ route('admin-equipos') }}"         class="adm-nav-link {{ request()->routeIs('admin-equipos') ? 'active' : '' }}"><span class="icon">🛡️</span> Equipos</a>
        <a href="{{ route('admin-horarios-prev') }}"   class="adm-nav-link {{ request()->routeIs('admin-horarios*') ? 'active' : '' }}"><span class="icon">🕐</span> Horarios</a>
        <a href="{{ route('admin-partidos') }}"        class="adm-nav-link {{ request()->routeIs('admin-partidos') ? 'active' : '' }}"><span class="icon">📋</span> Partidos</a>
        <div class="adm-nav-section">Contenido</div>
        <a href="{{ route('admin-doc') }}"             class="adm-nav-link {{ request()->routeIs('admin-doc') ? 'active' : '' }}"><span class="icon">📄</span> Documentos</a>
        <a href="{{ route('admin-consejos') }}"        class="adm-nav-link {{ request()->routeIs('admin-consejos') ? 'active' : '' }}"><span class="icon">💡</span> Consejos</a>
        <a href="{{ route('admin-imgs') }}"            class="adm-nav-link {{ request()->routeIs('admin-imgs') ? 'active' : '' }}"><span class="icon">🖼️</span> Imágenes</a>
        <div class="adm-nav-section">Inscripciones</div>
        <a href="{{ route('admin-preins') }}"          class="adm-nav-link {{ request()->routeIs('admin-preins') ? 'active' : '' }}"><span class="icon">📝</span> Pre-inscripciones</a>
        <a href="{{ route('admin-estados') }}"         class="adm-nav-link {{ request()->routeIs('admin-estados') ? 'active' : '' }}"><span class="icon">🔄</span> Control estados</a>

    @elseif(auth()->user()->hasAnyRole(['club', 'junta', 'angel']))
        <div class="adm-nav-section">Gestión</div>
        <a href="{{ route('admin-users') }}"           class="adm-nav-link {{ request()->routeIs('admin-users') ? 'active' : '' }}"><span class="icon">👤</span> Usuarios</a>
        <a href="{{ route('admin-jugadores') }}"       class="adm-nav-link {{ request()->routeIs('admin-jugadores') ? 'active' : '' }}"><span class="icon">🏀</span> Jugadores</a>
        <a href="{{ route('admin-inscripciones') }}"   class="adm-nav-link {{ request()->routeIs('admin-inscripciones') ? 'active' : '' }}"><span class="icon">📋</span> Inscripciones</a>
        <div class="adm-nav-section">Tienda</div>
        <a href="{{ route('admin-orders') }}"          class="adm-nav-link {{ request()->routeIs('admin-orders') ? 'active' : '' }}"><span class="icon">📦</span> Pedidos</a>
        <a href="{{ route('admin-products') }}"        class="adm-nav-link {{ request()->routeIs('admin-products') ? 'active' : '' }}"><span class="icon">🛍️</span> Productos</a>
        <div class="adm-nav-section">Campus</div>
        <a href="{{ route('admin.pagos.navidad') }}"   class="adm-nav-link"><span class="icon">🎄</span> Pagos campus</a>
        <a href="{{ route('admin.inscripciones.sb') }}" class="adm-nav-link"><span class="icon">⛷️</span> Campus SB</a>
        <a href="{{ route('admin.tiros.sb') }}"        class="adm-nav-link"><span class="icon">🎯</span> % Tiros</a>
    @endif
    @endauth

    {{-- Footer sidebar --}}
    <div class="adm-sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="display:flex;align-items:center;gap:.5rem;background:none;border:none;color:#475569;font-size:.78rem;font-weight:500;font-family:'Poppins',sans-serif;cursor:pointer;padding:.375rem .5rem;border-radius:.5rem;width:100%;transition:color .15s;" onmouseover="this.style.color='#f87171'" onmouseout="this.style.color='#475569'">
                <span>↩</span> Cerrar sesión
            </button>
        </form>
    </div>
</div>

{{-- Main --}}
<div class="adm-main">
    {{-- Topbar --}}
    <div class="adm-topbar">
        <p style="color:#f1f5f9;font-weight:700;font-size:.9rem;margin:0;font-family:'Poppins',sans-serif;">{{ $title }}</p>
        <div style="display:flex;align-items:center;gap:.75rem;">
            <span style="color:#475569;font-size:.78rem;font-family:'Poppins',sans-serif;">{{ auth()->user()->name ?? '' }}</span>
            <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#f97316,#7c3aed);display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;color:#fff;">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
        </div>
    </div>

    {{-- Contenido --}}
    <div class="adm-content">
        {{ $slot }}
    </div>
</div>

</x-app>