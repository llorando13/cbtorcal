<x-app title="Lista">

<x-header></x-header>

<h2>Jugadores seleccionados:</h2>
<ul>
    @foreach($jugadoresSeleccionados as $jugador)
        <li>{{ $jugador->nombre }}</li>
    @endforeach
</ul>

</x-app>
