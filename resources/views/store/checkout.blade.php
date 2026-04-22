<x-app title="Finalizar compra">

<style>
    * { box-sizing: border-box; }
    .cbt-input {
        display: block; width: 100%;
        background: #0f172a; border: 1.5px solid #1e293b;
        border-radius: .75rem; padding: .625rem 1rem;
        color: #f1f5f9; font-size: .875rem;
        font-family: 'Poppins', sans-serif;
        outline: none; transition: border-color .2s, box-shadow .2s;
        -webkit-appearance: none; appearance: none;
    }
    .cbt-input::placeholder { color: #334155; }
    .cbt-input:focus { border-color: rgba(249,115,22,.6); box-shadow: 0 0 0 3px rgba(249,115,22,.1); }
    .cbt-label { display:block;color:#64748b;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.375rem;font-family:'Poppins',sans-serif; }
</style>

<div style="min-height:100vh;background:#030712;font-family:'Poppins',sans-serif;">
    <div style="max-width:680px;margin:0 auto;padding:3rem 1.5rem;">

        {{-- Título --}}
        <div style="margin-bottom:2rem;">
            <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin:0 0 .375rem;">Último paso</p>
            <h1 style="color:#f1f5f9;font-size:1.875rem;font-weight:800;margin:0;letter-spacing:-.03em;">Finalizar compra</h1>
        </div>

        {{-- Aviso recogida --}}
        <div style="background:rgba(249,115,22,.06);border:1px solid rgba(249,115,22,.2);border-radius:1rem;padding:1rem 1.25rem;margin-bottom:1.75rem;">
            <p style="color:#f97316;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin:0 0 .375rem;">⚠ Aviso importante</p>
            <p style="color:#94a3b8;font-size:.8rem;line-height:1.7;margin:0;">
                Las sudaderas se podrán recoger en la sede del club:<br>
                <strong style="color:#f1f5f9;">Lunes, Miércoles y Viernes de 18h a 18:30h.</strong><br>
                Avisad con antelación al <strong style="color:#f1f5f9;">640 767 415</strong>
            </p>
        </div>

        {{-- Formulario --}}
        <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;overflow:hidden;">

            <form action="{{ route('checkout.process') }}" method="POST" style="padding:1.75rem;">
                @csrf

                <div style="display:flex;flex-direction:column;gap:1.25rem;">

                    <div>
                        <label class="cbt-label">Tipo de comprador</label>
                        <select name="tipo_cliente" id="tipo_cliente" required class="cbt-input">
                            <option value="familiar" selected>Único (36€)</option>
                        </select>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                        <div style="grid-column:span 2;">
                            <label class="cbt-label">Nombre completo <span style="color:#f97316">*</span></label>
                            <input class="cbt-input" type="text" name="name" placeholder="Nombre y apellidos" required>
                        </div>
                        <div>
                            <label class="cbt-label">Correo electrónico <span style="color:#f97316">*</span></label>
                            <input class="cbt-input" type="email" name="email" placeholder="correo@ejemplo.com" required>
                        </div>
                        <div>
                            <label class="cbt-label">DNI</label>
                            <input class="cbt-input" type="text" name="dni" placeholder="Ej: 12345678A">
                        </div>
                        <div style="grid-column:span 2;">
                            <label class="cbt-label">Dirección <span style="color:#f97316">*</span></label>
                            <input class="cbt-input" type="text" name="address" placeholder="Calle, número, piso..." required>
                        </div>
                        <div>
                            <label class="cbt-label">Ciudad <span style="color:#f97316">*</span></label>
                            <input class="cbt-input" type="text" name="city" placeholder="Antequera" required>
                        </div>
                        <div>
                            <label class="cbt-label">Código postal <span style="color:#f97316">*</span></label>
                            <input class="cbt-input" type="text" name="postal_code" placeholder="29200" required>
                        </div>
                    </div>

                    {{-- Personalización --}}
                    @php
                        $cartLower = collect($cart)->map(fn($i) => strtolower($i['name']));
                        $hasCamiseta = $cartLower->contains(fn($n) => str_contains($n, 'camiseta'));
                        $hasPantalon = $cartLower->contains(fn($n) => str_contains($n, 'pantalón'));
                        $hasCubre    = $cartLower->contains(fn($n) => str_contains($n, 'cubre'));
                    @endphp

                    @if($hasCamiseta || $hasPantalon || $hasCubre)
                    <div style="border-top:1px solid #1e293b;padding-top:1.25rem;">
                        <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin:0 0 1rem;">🎨 Personalización</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                            @if($hasCamiseta || $hasPantalon)
                            <div>
                                <label class="cbt-label">Número de dorsal</label>
                                <input class="cbt-input" type="text" name="dorsal" placeholder="Ej: 10">
                            </div>
                            @endif
                            @if($hasCamiseta || $hasCubre)
                            <div>
                                <label class="cbt-label">Nombre personalizado</label>
                                <input class="cbt-input" type="text" name="nombre_personalizado" placeholder="EN MAYÚSCULAS CON TILDES">
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                </div>

                {{-- Resumen + botón --}}
                <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid #1e293b;">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
                        <div>
                            <p style="color:#475569;font-size:.75rem;margin:0 0 .2rem;">Total del pedido</p>
                            <p style="color:#f97316;font-size:1.5rem;font-weight:800;margin:0;">
                                {{ number_format(collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']), 2) }} €
                            </p>
                        </div>
                        <button type="submit"
                            style="display:inline-flex;align-items:center;gap:.625rem;background:linear-gradient(to right,#f97316,#7c3aed);color:#fff;font-weight:800;font-size:.9rem;padding:.75rem 2rem;border-radius:.875rem;border:none;cursor:pointer;box-shadow:0 0 32px rgba(249,115,22,.2);font-family:'Poppins',sans-serif;">
                            ✉ Confirmar pedido
                        </button>
                    </div>
                </div>

            </form>
        </div>

        <div style="margin-top:1rem;text-align:center;">
            <a href="{{ route('cart.show') }}" style="color:#334155;font-size:.8rem;text-decoration:none;">← Volver al carrito</a>
        </div>
    </div>
</div>

</x-app>