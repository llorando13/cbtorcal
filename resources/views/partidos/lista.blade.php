<x-app title="Lista_de_Contactos">

    <x-header></x-header>

    <link rel="stylesheet" href="{{asset('css/lista_partidos.css')}}">
    <div class="lista">

        @foreach ($partidos as $partido)
        <ul class="contactos">
        <li><a href="{{route('detalles-partido',['id'=>$partido->id])}}">{{$partido->equipoLocal->nombre_equipo}} VS {{$partido->equipoVisitante->nombre_equipo}}</a></li>
    </ul>
        @endforeach



</div>

</x-app>
