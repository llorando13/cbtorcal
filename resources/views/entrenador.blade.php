@auth


    <x-app title="Entrenador">
        <x-header></x-header>



        <link rel="stylesheet" href="{{ asset('css/home_personal.css') }}">
        <script>
            window.onload = function() {
                var mensaje = "{{ session('mensaje') }}";
                if (mensaje && mensaje.trim() !== "") {
                    alert(mensaje);
                }
            }
            window.onload = function() {
                var error = "{{ session('error') }}";
                if (error && error.trim() !== "") {
                    alert(error);
                }
            }
        </script>


        @if (session('status'))
            <div class="status">
                {{ session('status') }}
            </div>
        @endif
        @if (session('mensaje'))
            <div class="status">
                {{ session('mensaje') }}
            </div>
        @endif
        <section class="asistencia">
            <div class="container">
                <div class="seccion-texto">
                    <h3>Asistencia</h3>
                    <p>Usa este apartado para administrar la asistencia de tus jugadores</p>
                </div>

                <div class="seccion-boton">
                    <a href="{{ route('asistencia', ['equipo' => auth()->user()->equipo_id, 'mes' => 'enero']) }}"><button
                            class="btn-asistencia">Administrar</button></a>
                </div>

                <div class="seccion-imagen">
                    <img src="{{ asset('css/img/entrenador/asistencia.png') }}" alt="asistencia">
                </div>

            </div>
        </section>

        <section class="convocatoria">
            <div class="container">
                <div class="seccion-texto">
                    <h3>Convocatoria</h3>
                    <p>Apartado de convocatoria de equipo. Puede revisar
                        y editar los puntos para la cnvocatoria pulsando al lado</p>
                </div>

                <div class="seccion-boton">
                    <a href="{{ route('mostrar-vista', ['equipo' => auth()->user()->equipo_id]) }}"><button
                            class="btn-editar">Editar</button></a>
                </div>

                <div class="seccion-imagen">
                    <img src="{{ asset('css/img/entrenador/convocatoria.png') }}" alt="convocatoria">
                </div>

            </div>
        </section>

        <section class="jugadores">
            <div class="container">
                <div class="seccion-texto">
                    <h3>Jugadores</h3>
                    <p>LLeva el registro de entrenamientos de tus jugadores,notas,intensidad y mucho mas</p>
                </div>

                <div class="seccion-boton">
                    <a href="{{ route('habilidades', ['equipo' => auth()->user()->equipo_id]) }}"><button
                            class="btn-ver">Gestionar</button></a>
                </div>

                <div class="seccion-imagen">
                    <img src="{{ asset('css/img/entrenador/jugadores.png') }}" alt="Jugadores">
                </div>

            </div>
        </section>

<section class="entrenamientos"> 
    <div class="container"> 
        <div class="seccion-texto"> 
            <h3>Consejos del Coordinador</h3> 
            <p>Consulta las recomendaciones y ejercicios semanales que el coordinador ha preparado para tu equipo.</p> 
        </div> 
        <div class="seccion-boton"> 
            <a href="{{ route('entrenador-recomendaciones') }}"><button class="btn-ver">Ver Consejos</button></a> </div> <div class="seccion-imagen"> <img src="{{ asset('css/img/entrenador/entrenamientos.png') }}" alt="entrenamientos"> 
        </div> 
    </div> 
</section>



        <section class="contactos">
            <div class="container">
                <div class="seccion-texto">
                    <h3>Contactos</h3>
                    <div class="contacto">
                        @foreach ($familiaresDelEquipo as $familiar)
                            <div class="datos-contacto">
                                <a
                                    href="{{ route('contacto.show', ['id' => $familiar->user_id]) }}">{{ $familiar->nombre }}</a>
                            </div>
                        @endforeach
                    </div>
                </div>



                <div class="seccion-boton">
                    <a href="{{ route('contactos.index') }}"><button class="btn-contactos">Mas Contactos</button></a>
                </div>

                <div class="seccion-imagen">
                    <img src="{{ asset('css/img/entrenador/agenda.png') }}" alt="asistencia">
                </div>

            </div>
        </section>

        


        <!--
                    <script>
                        function abrir() {
                            document.getElementById('ventana').style.display = 'block';

                        }

                        function cerrar() {
                            document.getElementById('ventana').style.display = 'none';
                        }
                    </script>
                <div id="fondoOscuro" class="fondo-oscuro"></div>-->

    </x-app>
@endauth
