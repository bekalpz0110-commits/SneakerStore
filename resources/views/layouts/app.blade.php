<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sneaker Store') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Forzamos el fondo oscuro para que tus letras blancas resalten */
            body {
                background-color: #0f0f0f !important;
                color: white;
            }
            /* Ajuste para la barra de navegación de Breeze */
            nav {
                background-color: #1a1a1a !important;
                border-bottom: 1px solid #333 !important;
            }
            nav a, nav button, nav span {
                color: #ffffff !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            @if (isset($header))
                <header class="bg-zinc-900 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{-- Aquí se inyectará el contenido de index, create y edit --}}
                @yield('content')
            </main>
        </div>
    </body>
</html>