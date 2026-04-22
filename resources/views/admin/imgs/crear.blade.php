<x-app title="Crear Imagen">
    

    <link rel="stylesheet" href="{{ asset('css/admin-inicio.css') }}">

    <x-header></x-header>

    @if (session('status'))
        <div class="status">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif
    
    @if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


    <x-menuHorizontal>
        <div class="containerAdmin">
            <h2 style="margin: 20px">Crear Nueva Imagen</h2>

            <div class="formContainer">
                <form action="{{ route('guardarImg') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="imagenes">Selecciona imágenes:</label>
        <input type="file" name="imagenes[]" id="imagenes" class="form-control" multiple required>
    </div>

    <button type="submit" class="btn btn-primary">Guardar Imágenes</button>
</form>

            </div>
        </div>
    </x-menuHorizontal>
</x-app>
