<!-- resources/views/contacto.blade.php -->

<x-app title="Formulario de Contacto">


    
    <link rel="stylesheet" href="{{ asset('css/wcontacto.css') }}">


    <div class="contact-form">
        
        <h2 style="display:flex; justify-content:center; margin-top: 20px">Formulario de Contacto</h2>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

                   <form action="{{ route('contacto.enviar') }}" method="POST">
                @csrf
                <div>
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                </div>
                <div>
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
                </div>
                <div>
                    <label for="asunto">Asunto</label>
                    <input type="text" id="asunto" name="asunto" value="{{ old('asunto') }}" required>
                </div>
                <div>
                    <label for="consulta">Consulta</label>
                    <textarea id="consulta" name="consulta" rows="4" required>{{ old('consulta') }}</textarea>
                </div>
                <div style="display:flex; justify-content:end; margin-right:7px;">
                    <button type="submit">Enviar</button>
                </div>
</form>

    </div>

</x-app>
