<x-admin-layout title="Pedidos">

    @if(session('status')) <div class="adm-flash success">✓ {{ session('status') }}</div> @endif

    <div class="adm-card">
        <div class="adm-card-header">
            <form action="{{ route('admin-orders') }}" method="GET" style="display:flex;gap:.5rem;">
                <input class="adm-input" type="search" name="search" placeholder="Buscar pedido..." value="{{ request('search') }}">
                <button type="submit" class="adm-btn secondary">Buscar</button>
            </form>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead><tr>
                    <th>Nombre</th><th>Email</th><th>Dirección</th><th>Ciudad</th><th>CP</th>
                    <th>Dorsal</th><th>Personalizado</th><th>Tallas</th><th>Total</th><th>Estado</th><th>Acciones</th>
                </tr></thead>
                <tbody>
                @foreach($orders as $o)
                <tr>
                    <td style="color:#f1f5f9;font-weight:600;">{{ $o->name }}</td>
                    <td>{{ $o->email }}</td>
                    <td>{{ $o->address }}</td>
                    <td>{{ $o->city }}</td>
                    <td>{{ $o->postal_code }}</td>
                    <td>{{ $o->dorsal ?? '—' }}</td>
                    <td>{{ $o->nombre_personalizado ?? '—' }}</td>
                    <td>
                        @if(!empty($o->cart))
                        @php $items = is_string($o->cart) ? json_decode($o->cart, true) : $o->cart; @endphp
                        @foreach((array)$items as $item)
                        <span class="adm-badge gray">{{ $item['name'] ?? '' }} @if(!empty($item['size']))({{ $item['size'] }})@endif</span>
                        @endforeach
                        @else — @endif
                    </td>
                    <td style="color:#f97316;font-weight:700;">{{ number_format($o->total_amount ?? 0, 2) }} €</td>
                    <td><span class="adm-badge {{ $o->status === 'completed' ? 'green' : 'orange' }}">{{ $o->status ?? 'pendiente' }}</span></td>
                    <td>
                        <div style="display:flex;gap:.375rem;">
                            <form action="{{ route('markOrderCompleted', $o->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="adm-btn green">✓</button>
                            </form>
                           <form action="{{ route('admin-orders.delete', $o->id) }}" method="POST" onsubmit="return confirm('¿Eliminar pedido?')">
                                @csrf
                                @method('DELETE')
                                <button class="adm-btn danger">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="adm-pagination">
            @if(!$orders->onFirstPage())
                <a href="{{ $orders->previousPageUrl() }}" class="adm-page-btn">← Anterior</a>
            @endif
            <span style="color:#334155;font-size:.78rem;margin:0 auto;">Página {{ $orders->currentPage() }} de {{ $orders->lastPage() }}</span>
            @if($orders->hasMorePages())
                <a href="{{ $orders->nextPageUrl() }}" class="adm-page-btn">Siguiente →</a>
            @endif
        </div>
    </div>

</x-admin-layout>