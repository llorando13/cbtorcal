<x-app title="Detalles-Partido">

<x-header></x-header>
<link rel="stylesheet" href="{{asset('css/detalles_partido.css')}}">

<div class="container-global">

    <div class="detalles">
        <h4>Detalles del Partido</h4>
        <div class="equipos">
            <div class="local">
                <img src="../{{$partido->equipoLocal->ruta_logo}}" alt="">
                <span>{{$partido->equipoLocal->nombre_equipo}}</span>

            </div>
            <span>VS</span>

            <div class="local">
                <img src="../{{$partido->equipoVisitante->ruta_logo}}" alt="">
            <span>{{$partido->equipoVisitante->nombre_equipo}}</span>

            </div>

        </div>
        <div class="horario">
            <span>Fecha y hora del partido: </span>
            <span>{{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y') }} - {{$partido->horaDeLlegada}}h</span>

        </div>
        <div class="camiseta">
            <span>Con equipacion {{$partido->equipacion}}</span>
        </div>
        <div class="lugar">
            <a href="{{$partido->equipoLocal->localizacion}}">
            <img src="{{asset('css/img/equipos/lugar.png')}}" alt="">
           <span>Localizacion</span>
        </a>
        </div>

    </div>

</div>

</x-app>
