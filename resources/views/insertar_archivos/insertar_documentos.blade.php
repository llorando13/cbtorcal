<x-app title="Insertar">
    <link rel="stylesheet" href="{{asset('css/insertar.css')}}">
    <x-header></x-header>

    <form action="{{route('insertar.documento')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <h2>Insertar Documentos</h2>
        @if(session('status'))
            <div class="status">
                {{ session('status') }}
            </div>
        @endif
        <div class="container">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" placeholder="Introduzca un nombre" value="{{old('nombre')}}">
            @error('nombre')
                <small style="color: red">{{$message}}</small>
            @enderror

            <label for="archivo">Documento:</label>
            <input type="file" name="archivos[]" id="archivo" multiple>
            <div id="dropArea" class="drop-area">
                <img src="{{asset('css/img/familiar/cargar.png')}}" alt="">
                Arrastra y suelta archivos aquí o haz clic para seleccionar archivos.
            </div>
            @error('archivo')
                <small style="color: red">{{$message}}</small>
            @enderror
        </div>
        
        <div class="btn"><button type="submit">Enviar</button></div>
    </form>

    <script src="{{asset('js/cargar_archivos.js')}}"></script>
</x-app>
