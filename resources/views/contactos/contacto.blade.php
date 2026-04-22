<x-app title="Contacto">

<x-header></x-header>
<link rel="stylesheet" href="{{asset('css/contacto.css')}}">









<div id="container" class="container">
    <img src="{{asset('css/img/perfil.png')}}" alt="">
    @if(isset($contactoSeleccionado))
        <div>{{ $contactoSeleccionado->nombre }} <a onclick="mostrar()">
            <img src="{{asset('css/img/editar.png')}}" alt="editar" class="editar">
        </a></div>





        <div><p>{{ $contactoSeleccionado->correo }}</p></div>
        <div style="display: flex;justify-content:center;"><a href="tel:{{$contactoSeleccionado->telefono}}"><img src="{{asset('css/img/tel-icon.png')}}" alt="telefono">{{$contactoSeleccionado->telefono}}</a></div>

    @endif










    <a href="{{route('entrenador.index',['equipo'=>auth()->user()->equipo])}}"><button>Volver</button></a>
</div>

<div class="form-editar">

    <form action="{{route('contacto.editarNombre',['id'=>$contactoSeleccionado->id])}}" method="POST">
        @csrf
        <h2>Editar nombre</h2>

        <label for="nombre">Nombre Contacto:</label>
        <input type="text" name="nombre" id="nombre" value="{{$contactoSeleccionado->nombre}}">

        <div class="btns">
        <button type="submit">Cambiar</button>

        <button type="button" onclick="cerrar()">Cerrar</button>
    </div>
    </form>
</div>


<script>
    function mostrar(){
        document.querySelector('.form-editar').style.display ='flex'
    }

    function cerrar(){
        document.querySelector('.form-editar').style.display = 'none';
    }
</script>

</x-app>


