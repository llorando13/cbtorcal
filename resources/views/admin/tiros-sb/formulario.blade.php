<x-app title="Registrar Tiros">

<x-header></x-header>
<x-menuHorizontal>

<div class="containerAdmin">

    <h2 style="margin:20px;">
        {{ $inscripcion->nombre_apellidos_jugador }}
    </h2>

    <form method="POST" action="{{ route('admin.tiros.sb.update', $inscripcion->id) }}">
        @csrf

        @for($i=1; $i<=5; $i++)
            <div style="margin:15px 0;">
                <label>Posición {{ $i }} (0–3)</label>
                <input type="number"
                       name="p{{ $i }}"
                       min="0"
                       max="3"
                       value="{{ $inscripcion->{'p'.$i} }}"
                       required>
            </div>
        @endfor

        <button type="submit" class="btn btn-success">
            Guardar
        </button>
    </form>

</div>

</x-menuHorizontal>
</x-app>