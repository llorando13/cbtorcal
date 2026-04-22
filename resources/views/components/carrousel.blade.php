<div class="relative max-w-4xl mx-auto">

    <div id="carousel" class="overflow-hidden rounded-2xl">
        <div id="carousel-track" class="flex transition-transform duration-500">

            @foreach ($imagenes as $i)
                <div class="min-w-full">
                    <img src="{{ asset($i->path) }}"
                         class="w-full h-[400px] object-cover">
                </div>
            @endforeach

        </div>
    </div>

    {{-- Botones --}}
    <button onclick="prevSlide()" class="absolute left-2 top-1/2 -translate-y-1/2 bg-black/50 text-white px-3 py-2 rounded-lg">
        ←
    </button>

    <button onclick="nextSlide()" class="absolute right-2 top-1/2 -translate-y-1/2 bg-black/50 text-white px-3 py-2 rounded-lg">
        →
    </button>

</div>