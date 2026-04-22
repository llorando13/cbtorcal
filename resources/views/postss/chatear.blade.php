<x-app title="chatear">

    <x-header></x-header>

    <link rel="stylesheet" href="{{asset('css/posts.css')}}">



    <div class="form-container">


        <form action="{{route('guardar-post')}}" method="POST">
            @csrf
            <h2>Sube tu Post</h2>

            <h4>Bienvenido {{$usuario->name}}, ¿que desea postear?</h4>
            <label for="titulo">Titulo:</label>
            <input type="text" name="titulo" id="titulo">
                @error('titulo')
                    <small style="color: red">{{$message}}</small>
                @enderror
            <label for="mensaje">Mensaje</label>
            <textarea name="mensaje" id="mensaje" cols="30" rows="10"></textarea>
            @error('mensaje')
                <small style="color: red">{{$message}}</small>
            @enderror
            <input type="hidden" name="user_id" id="user_id" value="{{$usuario->id}}">


            <button type="submit">Postear</button>

        </form>

    </div>



</x-app>
