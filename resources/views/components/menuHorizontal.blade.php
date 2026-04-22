<div class="contenedor">

    <link rel="stylesheet" href="{{ asset('css/admin-inicio.css') }}">
    <div class="fondo-gris">
        <div class="menuHorizontal">

            {{-- Solo visible para admin --}}
            @if(auth()->user()->hasRole('admin'))
                <a class="a" href="{{ route('admin-inicio') }}">Inicio</a>
                <a class="a" href="{{ route('admin-users') }}">Usuarios</a>
                <a class="a" href="{{ route('admin-jugadores') }}">Jugadores</a>
                <a class="a" href="{{ route('admin-equipos') }}">Equipos</a>
                <a class="a" href="{{ route('admin-horarios-prev') }}">Horario</a>
                <a class="a" href="{{ route('admin-partidos') }}">Partidos</a>
        
                {{-- Visible para admin y angel --}}
                @if(auth()->user()->hasAnyRole(['admin', 'angel']))
                    <a class="a" href="{{ route('admin-doc') }}">Documentos</a>
                    <a class="a" href="{{ route('admin-consejos') }}">Consejos</a>
                @endif
        
                <a class="a" href="{{ route('admin-imgs') }}">Imagenes</a>
                <a class="a" href="{{ route('admin-preins') }}">Pre-Inscripciones</a>
                <a class="a" href="{{ route('admin-estados') }}">Control de Estados</a>
                
                
                
        
            {{-- Solo visible para club --}}
            @elseif(auth()->user()->hasAnyRole(['admin', 'angel', 'club', 'junta']))
                <a class="a" href="{{ route('admin-users') }}">Usuarios</a>
                <a class="a" href="{{ route('admin-jugadores') }}">Jugadores</a>
                <a class="a" href="{{ route('admin-inscripciones') }}">Inscripciones</a>
                <a class="a" href="{{ route('admin-orders') }}">Pedidos Web</a>
                <a class="a" href="{{ route('admin-products') }}">Productos Web</a>
                <a class="a" href="{{ route('admin.pagos.navidad') }}">Pagos Campus</a>
                <a class="a" href="{{ route('admin.inscripciones.sb') }}">Campus SB</a>
                <a class="a" href="{{ route('admin.tiros.sb') }}">% Tiros</a>
            @endif
        
        </div>



    </div>
    <div class="fondo-azul">
        <div class="contenido">
            {{ $slot }}
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var links = document.querySelectorAll('.menuHorizontal .a');

            // Almacenar el índice del enlace activo en localStorage
            links.forEach(function(link, index) {
                link.addEventListener('click', function() {
                    localStorage.setItem('activeLinkIndex', index);
                    setActiveLink(index);
                });
            });

            // Obtener el índice del enlace activo de localStorage
            var activeLinkIndex = localStorage.getItem('activeLinkIndex');
            if (activeLinkIndex !== null) {
                setActiveLink(activeLinkIndex);
            }

            // Función para establecer el enlace activo
            function setActiveLink(index) {
                links.forEach(function(link) {
                    link.classList.remove('activo');
                });
                links[index].classList.add('activo');
            }
        });
    </script>

</div>
