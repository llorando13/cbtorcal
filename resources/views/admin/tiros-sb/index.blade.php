<x-app title="Control de Tiros Campus">

<x-header></x-header>
<x-menuHorizontal>

<div class="containerAdmin">

    <h2 style="margin:20px;">Control de Tiros – Campus SB</h2>

    @if(session('success'))
        <p style="color:green; font-weight:bold;">
            {{ session('success') }}
        </p>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Jugador</th>
                <th>Total</th>
                <th>%</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>
            @foreach($inscripciones as $i)
                <tr>
                    <td>{{ $i->nombre_apellidos_jugador }}</td>
                    <td>{{ $i->total_aciertos }}/15</td>
                    <td>
                        <strong style="
                            color:
                            {{ $i->porcentaje >= 70 ? 'green' :
                               ($i->porcentaje >= 40 ? 'orange' : 'red') }}">
                            {{ $i->porcentaje }}%
                        </strong>
                    </td>
                    <td>
                        <a href="{{ route('admin.tiros.sb.edit', $i->id) }}" class="btn">
                            Registrar
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

</x-menuHorizontal>
</x-app>