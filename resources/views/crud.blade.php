<x-app title="Entrenamiento">



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset('css/crud.css')}}">

    <x-header></x-header>


    <div class="container-global">

        <div class="menu-lateral">
            <div class="propio"><a href="{{route('crud-propio',['creador'=>auth()->user()->id])}}"><button>Propio</button></a></div>
            <div class="compartidos"><a href="{{route('crud')}}" class="compartidos"><button>Compartidos</button></a></div>
        </div>

<div class="contenedor2">
    @if(session('status'))
    <div class="status">
      {{ session('status') }}
    </div>
    @endif
    <table class="table caption-top">
        <h1 class="text-center p-3">Crud de Laravel9</h1>
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Nombre</th>
            <th scope="col">Ver</th>
            <th scope="col">Botones</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($datos as $d)
            <tr>
              <td>{{$d->id}}</td>
              <td>{{$d->nombre}}</td>
              <td>
                  <a href="{{ asset('storage/archivos/' . $d->documento) }}" target="_blank">
                      <button class="ver">Ver Documento</button>
                  </a>
              </td>
              <td>
                  <a href="{{ route('eliminar.archivo', ['id' => $d->id]) }}">Eliminar Archivo</a>

              </td>




            </tr>
        @endforeach


        </tbody>

      </table>
      <div class="botones">
        <a href="{{route('insertar.index')}}"><button>Subir</button></a>
      </div>

    </div>


</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

</x-app>
