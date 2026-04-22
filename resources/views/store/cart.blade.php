<x-app title="Carrito">

<style>
    * { box-sizing: border-box; }
    .cart-row {
        display: grid;
        grid-template-columns: 64px 1fr auto auto auto auto;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #1e293b;
        transition: background .15s;
        font-family: 'Poppins', sans-serif;
    }
    .cart-row:hover { background: rgba(255,255,255,.02); }
    .cart-row:last-child { border-bottom: none; }
    @media (max-width: 600px) {
        .cart-row { grid-template-columns: 56px 1fr; gap: .75rem; }
        .cart-row .hide-mobile { display: none; }
    }
</style>

<div style="min-height:100vh;background:#030712;font-family:'Poppins',sans-serif;">
    <div style="max-width:780px;margin:0 auto;padding:3rem 1.5rem;">

        {{-- Título --}}
        <div style="margin-bottom:2rem;">
            <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin:0 0 .375rem;">Tu selección</p>
            <h1 style="color:#f1f5f9;font-size:1.875rem;font-weight:800;margin:0;letter-spacing:-.03em;">Carrito 🛒</h1>
        </div>

        {{-- Flashes --}}
        @if(session('success'))
        <div style="background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.25);color:#4ade80;border-radius:.875rem;padding:.75rem 1rem;font-size:.875rem;font-weight:500;margin-bottom:1.25rem;">
            ✓ {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div style="background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.25);color:#f87171;border-radius:.875rem;padding:.75rem 1rem;font-size:.875rem;font-weight:500;margin-bottom:1.25rem;">
            ✕ {{ session('error') }}
        </div>
        @endif

        @if(empty($cart))
            {{-- Carrito vacío --}}
            <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:3rem 2rem;text-align:center;">
                <div style="font-size:3rem;margin-bottom:1rem;">🛒</div>
                <h3 style="color:#64748b;font-size:1rem;font-weight:600;margin:0 0 1.25rem;">Tu carrito está vacío</h3>
                <a href="{{ route('store.index') }}"
                   style="display:inline-flex;align-items:center;gap:.5rem;background:#f97316;color:#fff;font-weight:700;font-size:.875rem;padding:.625rem 1.5rem;border-radius:.875rem;text-decoration:none;">
                    Ver productos →
                </a>
            </div>
        @else
            {{-- Tabla carrito --}}
            <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;overflow:hidden;margin-bottom:1.25rem;">

                {{-- Cabecera --}}
                <div style="display:grid;grid-template-columns:64px 1fr auto auto auto auto;gap:1rem;padding:.75rem 1.25rem;border-bottom:1px solid #1e293b;background:#070d18;">
                    <div></div>
                    <div style="color:#334155;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;">Producto</div>
                    <div style="color:#334155;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;" class="hide-mobile">Talla</div>
                    <div style="color:#334155;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;" class="hide-mobile">Precio</div>
                    <div style="color:#334155;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;" class="hide-mobile">Total</div>
                    <div></div>
                </div>

                @php $total = 0; @endphp
                @foreach($cart as $key => $item)
                @php $total += $item['price'] * $item['quantity']; @endphp
                <div class="cart-row">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}"
                         style="width:56px;height:56px;object-fit:cover;border-radius:.75rem;border:1px solid #1e293b;">
                    <div>
                        <p style="color:#f1f5f9;font-size:.875rem;font-weight:600;margin:0;">{{ $item['name'] }}</p>
                        <p style="color:#475569;font-size:.75rem;margin:.2rem 0 0;">x{{ $item['quantity'] }}</p>
                    </div>
                    <div class="hide-mobile" style="color:#64748b;font-size:.8rem;">{{ $item['size'] ?? '—' }}</div>
                    <div class="hide-mobile" style="color:#94a3b8;font-size:.8rem;">{{ number_format($item['price'], 2) }} €</div>
                    <div class="hide-mobile" style="color:#f1f5f9;font-size:.875rem;font-weight:600;">{{ number_format($item['price'] * $item['quantity'], 2) }} €</div>
                    <form action="{{ route('cart.remove') }}" method="POST">
                        @csrf
                        <input type="hidden" name="key" value="{{ $key }}">
                        <button type="submit"
                            style="background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);color:#f87171;font-size:.75rem;font-weight:500;font-family:'Poppins',sans-serif;padding:.375rem .75rem;border-radius:.625rem;cursor:pointer;transition:all .15s;">
                            Quitar
                        </button>
                    </form>
                </div>
                @endforeach

                {{-- Subtotal --}}
                <div style="padding:1.25rem;border-top:1px solid #1e293b;background:#070d18;display:flex;justify-content:flex-end;align-items:center;gap:.75rem;">
                    <span style="color:#64748b;font-size:.875rem;">Total:</span>
                    <span style="color:#f97316;font-size:1.375rem;font-weight:800;">{{ number_format($total, 2) }} €</span>
                </div>
            </div>

            {{-- Acciones --}}
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
                <a href="{{ route('store.index') }}"
                   style="display:inline-flex;align-items:center;gap:.5rem;background:#0a0f1a;border:1px solid #1e293b;color:#64748b;font-size:.875rem;font-weight:500;text-decoration:none;padding:.625rem 1.25rem;border-radius:.875rem;font-family:'Poppins',sans-serif;">
                    ← Seguir comprando
                </a>
                <a href="{{ route('checkout.form') }}"
                   style="display:inline-flex;align-items:center;gap:.625rem;background:linear-gradient(to right,#f97316,#7c3aed);color:#fff;font-size:.9rem;font-weight:800;text-decoration:none;padding:.75rem 2rem;border-radius:.875rem;box-shadow:0 0 32px rgba(249,115,22,.2);font-family:'Poppins',sans-serif;">
                    Finalizar compra →
                </a>
            </div>
        @endif
    </div>
</div>

</x-app>