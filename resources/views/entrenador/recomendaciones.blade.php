<x-app title="Recomendaciones del Coordinador">
    <x-header></x-header>

    <div class="recomendaciones-container">
        <h2 class="recomendaciones-title">Recomendaciones del Coordinador</h2>

        @if($recomendaciones->isEmpty())
            <p>No hay recomendaciones publicadas aún.</p>
        @else
            <div class="recomendaciones-grid">
                @foreach($recomendaciones as $rec)
                    <div class="recomendacion-card">
                        <h3 class="recomendacion-title">{{ $rec->title }}</h3>
                        <p class="recomendacion-fecha">
                            Publicado: {{ $rec->published_at ? \Carbon\Carbon::parse($rec->published_at)->format('d/m/Y') : 'Sin fecha' }}
                        </p>
                        <p class="recomendacion-content">{!! nl2br(e($rec->content)) !!}</p>

                        @if($rec->file_path)
                            <a href="{{ asset($rec->file_path) }}" target="_blank" class="recomendacion-file">
                                📄 Ver archivo adjunto
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app>


