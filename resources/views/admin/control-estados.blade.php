<x-app title="Control de Estados">
    <x-header />
    <link rel="stylesheet" href="{{asset('css/estados.css')}}">

    <x-menuHorizontal>
        
        <div class="mejoras-container">
            <a class="mejora" href="{{route('admin-entrenamientos')}}">Entrenamiento General</a>
            <a class="mejora" href="{{route('admin-competiciones')}}">Competición</a>
            <a class="mejora">Juegos</a>
            <a class="mejora">Preparación Fisica</a>
            <a class="mejora">MTCBI</a>
            <a class="mejora">MTCC</a>
        </div>
        
    </x-menuHorizontal>
    
    @livewireScripts

</x-app>
