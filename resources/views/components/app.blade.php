<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'CB Torcal' }} — CB Torcal</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('css/img/favicon.ico') }}">

    {{-- PWA --}}
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#6B21A8">

    {{-- Fuente principal --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;900&display=swap" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Tailwind + assets compilados --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Livewire styles --}}
    @livewireStyles

    <style>
        body { font-family: 'Poppins', sans-serif; }
        /* Scrollbar oscura coherente con el tema */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #111827; }
        ::-webkit-scrollbar-thumb { background: #6B21A8; border-radius: 999px; }
        ::-webkit-scrollbar-thumb:hover { background: #F97316; }
    </style>
</head>
<body class="bg-gray-950 text-white antialiased">

    {{-- Slot principal --}}
    {{ $slot }}

    {{-- Livewire scripts --}}
    @livewireScripts

    {{-- Service Worker PWA --}}


</body>
</html>