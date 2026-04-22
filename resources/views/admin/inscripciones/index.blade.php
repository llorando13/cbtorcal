<x-admin-layout title="Inscripciones">

    {{-- Stats --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:1rem;margin-bottom:1.5rem;">
        <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.25rem;padding:1.25rem;">
            <p style="color:#334155;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin:0 0 .375rem;">Total inscripciones</p>
            <p style="color:#f97316;font-size:1.75rem;font-weight:800;margin:0;font-family:'Poppins',sans-serif;">{{ $totalInscripciones }}</p>
        </div>
        <div style="background:#0a0f1a;border:1px solid rgba(239,68,68,.2);border-radius:1.25rem;padding:1.25rem;">
            <p style="color:#334155;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin:0 0 .375rem;">Duplicadas</p>
            <p style="color:#f87171;font-size:1.75rem;font-weight:800;margin:0;font-family:'Poppins',sans-serif;">{{ $duplicados }}</p>
        </div>
    </div>

    {{-- Botón duplicados --}}
    @if($duplicados > 0)
    <div style="margin-bottom:1.5rem;">
        <button onclick="document.getElementById('modal-dups').style.display='flex'"
            class="adm-btn" style="background:rgba(239,68,68,.1);color:#f87171;border:1px solid rgba(239,68,68,.2);">
            ⚠ Ver duplicados ({{ $duplicados }})
        </button>
    </div>
    @endif

    {{-- Modal duplicados --}}
    <div id="modal-dups" style="display:none;position:fixed;inset:0;z-index:200;background:rgba(0,0,0,.75);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:1rem;" onclick="if(event.target===this)this.style.display='none'">
        <div style="background:#0a0f1a;border:1px solid #1e293b;border-radius:1.5rem;padding:1.5rem;max-width:700px;width:100%;max-height:85vh;overflow-y:auto;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
                <p style="color:#f87171;font-weight:700;margin:0;font-family:'Poppins',sans-serif;">Inscripciones duplicadas</p>
                <button onclick="document.getElementById('modal-dups').style.display='none'" style="background:none;border:none;color:#64748b;font-size:1.25rem;cursor:pointer;">✕</button>
            </div>
            @if($duplicadosDetalles->isEmpty())
                <p style="color:#475569;text-align:center;padding:1rem;">No hay duplicados</p>
            @else
            <div style="overflow-x:auto;">
                <table class="adm-table">
                    <thead><tr><th>Nombre</th><th>Apellidos</th><th>DNI Tutor</th><th>Email</th><th>Dorsal</th><th>F. Nacimiento</th></tr></thead>
                    <tbody>
                    @foreach($duplicadosDetalles as $d)
                    <tr>
                        <td>{{ $d->nombre_jugador }}</td>
                        <td>{{ $d->apellidos_jugador }}</td>
                        <td style="font-family:monospace;font-size:.75rem;">{{ $d->dni_tutor }}</td>
                        <td>{{ $d->email_tutor }}</td>
                        <td>{{ $d->dorsal }}</td>
                        <td>{{ $d->fechaNacimiento_jugador }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- Tabla principal --}}
    <div class="adm-card">
        <div class="adm-card-header">
            <form action="{{ route('admin-inscripciones') }}" method="GET" style="display:flex;gap:.5rem;">
                <input class="adm-input" type="search" name="search" placeholder="Buscar tutor o jugador..." value="{{ request('search') }}">
                <button type="submit" class="adm-btn secondary">Buscar</button>
            </form>
            <a href="{{ route('exportarCsv', ['search' => request('search')]) }}" class="adm-btn green">⬇ Exportar CSV</a>
        </div>

        <div class="adm-table-wrap">
            @if($inscripciones->isNotEmpty())
            <table class="adm-table">
                <thead><tr>
                    @foreach(array_keys($inscripciones->first()->getAttributes()) as $col)
                    <th>{{ ucfirst($col) }}</th>
                    @endforeach
                </tr></thead>
                <tbody>
                @foreach($inscripciones as $i)
                <tr>
                    @foreach($i->getAttributes() as $val)
                    <td>{{ $val }}</td>
                    @endforeach
                </tr>
                @endforeach
                </tbody>
            </table>
            @else
            <div style="padding:3rem;text-align:center;color:#334155;">No hay inscripciones</div>
            @endif
        </div>

        <div class="adm-pagination">
            @if(!$inscripciones->onFirstPage())
                <a href="{{ $inscripciones->previousPageUrl() }}" class="adm-page-btn">← Anterior</a>
            @endif
            <span style="color:#334155;font-size:.78rem;margin:0 auto;">Página {{ $inscripciones->currentPage() }} de {{ $inscripciones->lastPage() }}</span>
            @if($inscripciones->hasMorePages())
                <a href="{{ $inscripciones->nextPageUrl() }}" class="adm-page-btn">Siguiente →</a>
            @endif
        </div>
    </div>

</x-admin-layout>