<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
        <main class="min-h-screen flex items-center justify-center px-4">
            <div class="max-w-md w-full bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 text-center">
                <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">
                    CRUD de usuarios
                </h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Sistema de administración de usuarios en Laravel.
                </p>
                <a href="{{ route('login') }}" class="mt-6 inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition">
                    Iniciar sesión
                </a>
            </div>
        </main>
    </body>
</html>
