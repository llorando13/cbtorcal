<x-app title="Lista_de_Contactos">

    <x-header></x-header>

    <link rel="stylesheet" href="{{ asset('css/lista_contacto.css') }}">
    <div class="lista">

        @foreach ($contactos as $list)
            <ul class="contactos">
                <li><a href="{{ route('contacto.show', ['id' => $list->id]) }}">{{ $list->name }}</a>
                    <a href="tel:{{ $list->telefono }}"><img src="{{ asset('css/img/tel-icon.png') }}" alt="tel"
                            style="width: 35px"></a>
                </li>
            </ul>
        @endforeach



    </div>

</x-app>
