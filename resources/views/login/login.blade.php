@guest
<x-app title="Login">


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="{{asset('css/login.css')}}">

    <link rel="stylesheet" href="{{asset('font-awesome-4.7.0/css/font-awesome.min.css')}}">
    

    <form action="{{route('login.store')}}" method="POST">
        @csrf
        <div class="container-img"><a href="{{route('inicio')}}"><img src="{{asset('css/img/Logo_GOD.png')}}" alt="Logo"></a></div>
        <h2>Login</h2>
        @if(session('status'))
        <div class="status">
          {{ session('status') }}
        </div>
        @endif
        
        @if(session('error'))
          <div class="alert alert-danger text-center mt-2">
            {{ session('error') }}
          </div>
        @endif

        
        <div class="container">
            <label for="email">Correo:</label>
            <input type="email" name="email" id="email" placeholder="Introduzca un correo" value="{{old('email')}}">
            @error('email')
                <small style="color: red">{{$message}}</small>
            @enderror
            <div class="div_password">
            <label for="password">Contraseña:</label>
            <input type="password" name="password" id="password" placeholder="Introduzca una contraseña">
            <span class="mostrar_password" onclick="mostrarPassword()"><i id="eyeIcon" class="fa fa-eye-slash" aria-hidden="true"></i></span>

            </div>
            @error('password')
                <small style="color: red">{{$message}}</small>
            @enderror
            <div class="remember" style="display:flex;justify-content:center; mt-2">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Recuerdame</label>
            <a href="{{route('password.request')}}">¿Olvidate la contraseña?</a>
            </div>
        </div>
        <div class="botones">
            <div class="boton rounded-pill"><button class="rounded-pill" type="submit"><b>Ingresar</b></button></div>
        </div>
    </form>


    <script>
        function mostrarPassword() {
            var passwordInput = document.getElementById("password");


            if (passwordInput.type === "password") {
                passwordInput.type = "text";

            } else {
                passwordInput.type = "password";

            }
        }
        </script>


</x-app>
@endguest
