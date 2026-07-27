<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ColorSense') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased" x-data>
        <div class="min-h-screen bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Alert Component -->
        <div x-data="{ show: false, type: '', message: '' }" 
            x-show="show" 
            x-transition:enter="transition ease-out duration-200 transform"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4"
            x-init="
                window.addEventListener('show-alert', event => {
                    type = event.detail.type;
                    message = event.detail.message;
                    show = true;
                    setTimeout(() => show = false, 3000);
                });
            "
            class="fixed top-4 left-1/2 transform -translate-x-1/2 w-96 p-4 rounded-lg shadow-lg"
            :class="{
                'bg-red-500 text-white': type === 'danger',
                'bg-green-500 text-white': type === 'success',
                'bg-yellow-500 text-black': type === 'info',
            }"
        >
            <p x-text="message"></p>
        </div>

        @if(auth()->check() && auth()->user()->isAdmin() && session('admin_view'))
            <div class="fixed bottom-4 left-4 bg-yellow-500 text-white text-xs font-bold px-3 py-1 rounded shadow-lg z-50">
                Currently viewing as an Admin
            </div>
        @endif
    </body>

</html>
