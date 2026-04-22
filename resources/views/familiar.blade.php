<x-app title="Familiar">
<link rel="stylesheet" href="{{asset('css/horarios_clasificacion.css')}}">
<x-header></x-header>
<link rel="stylesheet" href="{{asset('css/home_personal.css')}}">
<link rel="stylesheet" href="{{asset('css/partidos.css')}}">

<script>
    window.onload = function() {
   var mensaje = "{{ session('mensaje') }}";
   if (mensaje && mensaje.trim() !== "") {
       alert(mensaje);
   }
}
</script>
<section class="asistencias">
    <div class="container">
        <div class="secciones seccion-texto">
            <h3>Partidos</h3>
            <div class="partidos">
                @foreach ($partidos as $partido)
                <div class="partido">
                        <a href="{{route('detalles-partido',['id'=>$partido->id])}}">{{$partido->equipoLocal->nombre_equipo}} VS {{$partido->equipoVisitante->nombre_equipo}}</a>

                </div>
                @endforeach
            </div>
        </div>

        <div class="secciones seccion-boton">
            <a href="{{route('lista-partidos',['equipo'=>auth()->user()->equipo_id])}}"><button class="btn-asistencia">Ver Todos</button></a>
        </div>

        <div class="secciones seccion-imagen">
            <img src="{{asset('css/img/familiar/partidos.png')}}" alt="asistencia">
        </div>

    </div>
</section>

<section class="convocatoria">
    <div class="container">
        <div class="secciones seccion-texto">
            <h3>Subida de Archivos</h3>
            <p>En este apartado podrás ver un listado con todos aquellos
                archivos que debas entregar con su tiempo limite y fecha
            </p>
        </div>

        <div class="secciones seccion-boton">
            @if (isset($archivoslistado))
            @foreach ($archivoslistado as $alistado)
                <a href="{{route('insertar_documento.index')}}"><button class="btn-ver">{{$alistado->name}}</button></a>
            @endforeach
            
            @endif
        </div>

        <div class="secciones seccion-imagen">
            <img src="{{asset('css/img/familiar/archivos.png')}}" alt="asistencia">
        </div>

    </div>
</section>

<section class="horarios">
    <div class="container-global">
        <div class="container-horarios">
            <div class="horario">
                <h3>Horarios</h3>
                <div>
                    @foreach ($horarios as $horario)
                    <p>{{$horario->dia}} de {{date('H:i', strtotime($horario->hora_entrada))}}h a {{date('H:i', strtotime($horario->hora_salida))}}h</p>
                    @endforeach
                </div>
            </div>
            <div class="img-horario">
                <img src="{{asset('css/img/familiar/horario.png')}}" alt="horario">
            </div>
        </div>
    </div>
</section>


<section class="convocatorias">
    <h3>Convocados</h3>
    <div class="convocados">

       @foreach ($convocados as $convocado)
       @dd($convocado)
          <div class="convocado">{{$convocado->nombre}}</div>
       @endforeach
    </div>
</section>





</x-app>
