<x-app title="Tienda">

{{-- ── Flashes ──────────────────────────────────────────────── --}}
@if(session('success'))
<div style="position:fixed;top:1rem;left:50%;transform:translateX(-50%);z-index:9999;background:#22c55e;color:#fff;padding:.75rem 1.5rem;border-radius:1rem;font-size:.875rem;font-weight:600;font-family:'Poppins',sans-serif;box-shadow:0 8px 32px rgba(0,0,0,.5);">
    ✓ {{ session('success') }}
</div>
@endif
@if(session('error'))
<div style="position:fixed;top:1rem;left:50%;transform:translateX(-50%);z-index:9999;background:#ef4444;color:#fff;padding:.75rem 1.5rem;border-radius:1rem;font-size:.875rem;font-weight:600;font-family:'Poppins',sans-serif;box-shadow:0 8px 32px rgba(0,0,0,.5);">
    ✕ {{ session('error') }}
</div>
@endif

<style>
    * { box-sizing: border-box; }
    .store-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.5rem;
    }
    .product-card {
        background: #0a0f1a;
        border: 1px solid #1e293b;
        border-radius: 1.25rem;
        overflow: hidden;
        transition: transform .2s, box-shadow .2s, border-color .2s;
        font-family: 'Poppins', sans-serif;
    }
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 48px rgba(0,0,0,.5);
        border-color: rgba(249,115,22,.3);
    }
    .product-img-wrap {
        position: relative;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        background: #070d18;
    }
    .product-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: opacity .3s;
        position: absolute;
        top: 0; left: 0;
    }
    .product-img-wrap .img-hover { opacity: 0; }
    .product-card:hover .img-main  { opacity: 0; }
    .product-card:hover .img-hover { opacity: 1; }

    .cbt-select {
        display: block; width: 100%;
        background: #070d18; border: 1.5px solid #1e293b;
        border-radius: .625rem; padding: .5rem .875rem;
        color: #94a3b8; font-size: .8rem;
        font-family: 'Poppins', sans-serif; outline: none;
        appearance: none; -webkit-appearance: none;
        cursor: pointer; transition: border-color .15s;
    }
    .cbt-select:focus { border-color: rgba(249,115,22,.5); }

    .btn-add {
        display: block; width: 100%;
        background: #f97316; color: #fff;
        font-weight: 700; font-size: .875rem;
        font-family: 'Poppins', sans-serif;
        border: none; border-radius: .75rem;
        padding: .625rem 1rem; cursor: pointer;
        transition: background .15s;
    }
    .btn-add:hover { background: #ea6c0b; }

    .btn-size-guide {
        display: inline-flex; align-items: center; gap: .35rem;
        color: #64748b; font-size: .75rem; font-weight: 500;
        font-family: 'Poppins', sans-serif;
        background: none; border: none; cursor: pointer;
        padding: .25rem 0; transition: color .15s;
        text-decoration: underline; text-underline-offset: 3px;
    }
    .btn-size-guide:hover { color: #94a3b8; }

    /* Modal guía tallas */
    .size-modal-overlay {
        display: none; position: fixed; inset: 0; z-index: 200;
        background: rgba(0,0,0,.75); backdrop-filter: blur(4px);
        align-items: center; justify-content: center; padding: 1rem;
    }
    .size-modal-overlay.open { display: flex; }
    .size-modal-box {
        background: #0a0f1a; border: 1px solid #1e293b;
        border-radius: 1.25rem; padding: 1.5rem;
        max-width: 480px; width: 100%;
        max-height: 90vh; overflow-y: auto;
        position: relative;
    }
    .size-guide-img { width: 100%; border-radius: .75rem; }
</style>

<div style="min-height:100vh;background:#030712;font-family:'Poppins',sans-serif;">

    {{-- Header tienda --}}
    <div style="max-width:1100px;margin:0 auto;padding:3rem 1.5rem 0;">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:2.5rem;">
            <div>
                <p style="color:#f97316;font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin:0 0 .375rem;">CB Torcal</p>
                <h1 style="color:#f1f5f9;font-size:2rem;font-weight:800;margin:0;letter-spacing:-.03em;">Tienda Oficial 🏀</h1>
                <p style="color:#334155;font-size:.85rem;margin:.5rem 0 0;">Equipación oficial del club</p>
            </div>
            <a href="{{ route('cart.show') }}"
               style="display:inline-flex;align-items:center;gap:.625rem;background:#0a0f1a;border:1px solid #1e293b;color:#94a3b8;font-size:.875rem;font-weight:600;text-decoration:none;padding:.625rem 1.25rem;border-radius:.875rem;transition:all .15s;"
               onmouseover="this.style.borderColor='#334155';this.style.color='#f1f5f9';"
               onmouseout="this.style.borderColor='#1e293b';this.style.color='#94a3b8';">
                🛒 Ver carrito
                @php $cartCount = count(session('cart', [])); @endphp
                @if($cartCount > 0)
                    <span style="background:#f97316;color:#fff;font-size:.7rem;font-weight:700;padding:.15rem .5rem;border-radius:999px;">{{ $cartCount }}</span>
                @endif
            </a>
        </div>

        {{-- Grid productos --}}
        <div class="store-grid" style="padding-bottom:4rem;">
            @foreach($products as $product)
            <div class="product-card">

                {{-- Imagen --}}
                <div class="product-img-wrap">
                    <img class="img-main" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    <img class="img-hover" src="{{ asset('css/img/store/hover/4.jpg') }}" alt="{{ $product->name }}">
                </div>

                {{-- Info --}}
                <div style="padding:1.25rem;">
                    <h3 style="color:#f1f5f9;font-size:.95rem;font-weight:700;margin:0 0 .375rem;">{{ $product->name }}</h3>
                    <p style="color:#475569;font-size:.78rem;line-height:1.6;margin:0 0 .875rem;">{{ $product->description }}</p>

                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
                        <span style="color:#f97316;font-size:1.125rem;font-weight:800;">{{ number_format($product->price, 2) }} €</span>
                        @if($product->sizes->isNotEmpty())
                            <button class="btn-size-guide" onclick="openSizeGuide('{{ $product->id }}')">
                                📏 Guía de tallas
                            </button>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('cart.add') }}" onsubmit="return validarTalla({{ $product->id }})">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        @if($product->sizes->isNotEmpty())
                            <div style="margin-bottom:.75rem;">
                                <select id="size-{{ $product->id }}" name="size" class="cbt-select">
                                    <option value="">Seleccionar talla</option>
                                    @foreach($product->sizes as $size)
                                        <option value="{{ $size->name }}">{{ $size->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <button type="submit" class="btn-add">Añadir al carrito</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Modal guía de tallas --}}
<div id="sizeGuideModal" class="size-modal-overlay" onclick="if(event.target===this)closeSizeGuide()">
    <div class="size-modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
            <h3 style="color:#f1f5f9;font-size:1rem;font-weight:700;margin:0;font-family:'Poppins',sans-serif;">Guía de tallas</h3>
            <button onclick="closeSizeGuide()" style="background:none;border:none;color:#64748b;font-size:1.25rem;cursor:pointer;padding:.25rem;">✕</button>
        </div>
        <div id="sizeGuideImages"></div>
    </div>
</div>

<script>
    function validarTalla(productId) {
        const select = document.getElementById('size-' + productId);
        if (select && select.value === '') {
            alert('Selecciona una talla antes de añadir al carrito.');
            return false;
        }
        return true;
    }

    function openSizeGuide(productId) {
        const container = document.getElementById('sizeGuideImages');
        container.innerHTML = '';
        const map = { 1: ['guia-camiseta-1.jpg'], 2: ['guia-camiseta-1.jpg'], 4: ['guia-sudadera-1.jpeg'], 5: ['guia-pantalon-1.jpg'], 6: ['guia-cubre-1.jpg'] };
        const images = map[parseInt(productId)] || [];
        images.forEach(img => {
            const el = document.createElement('img');
            el.src = 'css/img/store/' + img;
            el.className = 'size-guide-img';
            container.appendChild(el);
        });
        document.getElementById('sizeGuideModal').classList.add('open');
    }

    function closeSizeGuide() {
        document.getElementById('sizeGuideModal').classList.remove('open');
    }
</script>

</x-app>