<x-app title="Perfil">
    <x-header></x-header>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/perfil.css') }}">

    <div class="menuFondo">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <form action="{{ route('perfil.update') }}" method="POST" class="d-flex flex-column">
                @csrf
                <h3 class="mt-5">Puede cambiar su nombre de usuario</h3>
                <label for="name">Nombre de usuario</label>
                <input type="text" name="name" id="name" value="{{ $users->name }}" class="p-2">
                @error('name')
                    <span class="text-danger">*{{ $message }}</span>
                @enderror

                <h3 class="mt-3"> Puede cambiar su email de usuario</h3>
                <label for="email">Correo electrónico</label>
                <input type="email" name="email" id="email" value="{{ $users->email }}" class="p-2">
                @error('email')
                    <span class="text-danger">*{{ $message }}</span>
                @enderror

                <!--
                <h3> Puede cambiar su contraseña de usuario</h3>
                <a href="{{ route('password.request') }}" class="btn btn-danger">Restaurar</a>
                -->
                <h3 class="mt-3"> Puede cambiar su telefono</h3>
                <label for="telefono">Teléfono</label>
                <input type="text" name="telefono" id="telefono" value="{{ $users->movil }}" class="p-2">
                @error('telefono')
                    <span class="text-danger">*{{ $message }}</span>
                @enderror

                <button type="submit" class="mt-4 col-4 m-auto">Actualizar</button>

            </form>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</x-app>
