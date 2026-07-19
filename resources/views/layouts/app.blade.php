<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

        @livewireStyles
    </head>
    <body class="bg-zinc-50">
        <div class="flex h-screen">

            <!-- Sidebar -->
            <livewire:layout.sidebar />

            <!-- Primary Sheet -->
            <main class="flex-1 overflow-auto">

                {{ $slot }}
            </main>

            <!-- Secondary Sheet -->
            <livewire:sheet />

        </div>

        @livewireScripts
        @fluxScripts
    </body>
</html>
