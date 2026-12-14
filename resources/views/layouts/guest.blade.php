<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SertiKom') }} — Portal Masuk</title>

        <!-- Google Fonts: Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 bg-slate-50 selection:bg-sky-500 selection:text-white min-h-screen">
        <div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden bg-gradient-to-b from-slate-50 via-sky-50/20 to-slate-100">
            <!-- Decorative Background Glow -->
            <div class="absolute -top-32 -left-32 w-80 h-80 bg-sky-200/35 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-blue-200/30 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative w-full max-w-md">
                {{ $slot }}
            </div>

            <!-- Footer info -->
            <div class="mt-8 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} SertiKom &bull; UIN Siber Syekh Nurjati Cirebon. All rights reserved.
            </div>
        </div>
    </body>
</html>
