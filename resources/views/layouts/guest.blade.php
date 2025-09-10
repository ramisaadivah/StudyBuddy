<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Add background image for guest pages */
            body, html {
                height: 100%;
                margin: 0;
            }
            body {
                background-image: url('{{ asset('background.jpg') }}');
                background-size: cover;
                background-repeat: no-repeat;
                background-position: center;
                min-height: 100vh;
            }
            /* Overlay for readability of page contents */
            .guest-bg-overlay {
                background-color: rgba(255, 255, 255, 0.85);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 1rem;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="guest-bg-overlay">
            {{ $slot }}
        </div>
    </body>
</html>
