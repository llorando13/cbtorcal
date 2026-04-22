<x-app title="Pedido confirmado">

<div style="min-height:100vh;background:#030712;font-family:'Poppins',sans-serif;display:flex;align-items:center;justify-content:center;padding:2rem 1rem;">
    <div style="width:100%;max-width:540px;">

        {{-- Icono animado --}}
        <div style="text-align:center;margin-bottom:2rem;">
            <div style="display:inline-flex;align-items:center;justify-content:center;width:80px;height:80px;background:rgba(34,197,94,.1);border:2px solid rgba(34,197,94,.25);border-radius:50%;animation:pop .5s ease;margin-bottom:1.25rem;">
                <span style="font-size:2.25rem;">✅</span>
            </div>
            <h1 style="color:#f1f5f9;font-size:1.75rem;font-weight:800;margin:0 0 .5rem;letter-spacing:-.03em;">¡Gracias por tu compra!</h1>
            <p style="color:#475569;font-size:.875rem;margin:0;">Tu pedido ha sido procesado correctamente.</p>
        </div>

        @if(session('order_data'))
        @php $order = session('order_data'); @endphp

        {{-- Resumen --}}
        <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;overflow:hidden;margin-bottom:1.25rem;">
            <div style="padding:1rem 1.25rem;border-bottom:1px solid #1e293b;background:#070d18;">
                <p style="color:#64748b;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin:0;">Resumen del pedido</p>
            </div>
            @foreach($order['items'] as $item)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:.875rem 1.25rem;border-bottom:1px solid #0f172a;">
                <div>
                    <p style="color:#f1f5f9;font-size:.875rem;font-weight:600;margin:0;">{{ $item['name'] }}</p>
                    <p style="color:#334155;font-size:.75rem;margin:.2rem 0 0;">x{{ $item['quantity'] }}</p>
                </div>
                <span style="color:#94a3b8;font-size:.875rem;font-weight:600;">{{ number_format($item['price'] * $item['quantity'], 2) }} €</span>
            </div>
            @endforeach
            <div style="display:flex;justify-content:space-between;align-items:center;padding:1rem 1.25rem;background:#070d18;">
                <span style="color:#64748b;font-size:.875rem;">Total pagado</span>
                <span style="color:#f97316;font-size:1.25rem;font-weight:800;">{{ number_format($order['total'], 2) }} €</span>
            </div>
        </div>

        @if(!empty($order['personalization']) && (($order['personalization']['nombre_personalizado'] ?? null) || ($order['personalization']['dorsal'] ?? null)))
        <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:1.25rem;margin-bottom:1.25rem;">
            <p style="color:#f97316;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin:0 0 .75rem;">Personalización</p>
            @if($order['personalization']['nombre_personalizado'] ?? null)
            <p style="color:#94a3b8;font-size:.875rem;margin:0 0 .375rem;">Nombre: <strong style="color:#f1f5f9;">{{ $order['personalization']['nombre_personalizado'] }}</strong></p>
            @endif
            @if($order['personalization']['dorsal'] ?? null)
            <p style="color:#94a3b8;font-size:.875rem;margin:0;">Dorsal: <strong style="color:#f1f5f9;">{{ $order['personalization']['dorsal'] }}</strong></p>
            @endif
        </div>
        @endif

        @endif

        <div style="text-align:center;">
            <a href="{{ route('store.index') }}"
               style="display:inline-flex;align-items:center;gap:.625rem;background:#f97316;color:#fff;font-size:.9rem;font-weight:700;text-decoration:none;padding:.75rem 2rem;border-radius:.875rem;font-family:'Poppins',sans-serif;">
                ← Volver a la tienda
            </a>
        </div>
    </div>
</div>

<style>
    @keyframes pop { from { transform:scale(.5);opacity:0; } to { transform:scale(1);opacity:1; } }
</style>

</x-app>







