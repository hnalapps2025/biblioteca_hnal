<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Acceso') | {{ config('app.name', 'Biblioteca Digital Institucional') }}</title>
    <!-- Fuentes Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            200: '#b9ddfd',
                            500: '#0066cc',
                            600: '#0052a3',
                            700: '#003d7a',
                            800: '#002952',
                            900: '#001a33',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="/vendor/alpine.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Fondos decorativos -->
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-cyan-600/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full @yield('container_max_w', 'max-w-md') relative z-10 my-4 transition-all duration-300">
        <!-- Logo Institucional -->
        @hasSection('custom_header')
            @yield('custom_header')
        @else
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-blue-700 to-cyan-500 shadow-lg shadow-blue-500/25 mb-4 text-white">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-white">{{ config('app.name') }}</h1>
                <p class="text-sm text-slate-400 mt-1">Plataforma Digital de Consulta y Documentación</p>
            </div>
        @endif

        @if(session('alerta'))
            <div class="mb-6 p-4 rounded-xl border text-sm flex items-start gap-3 {{ session('alerta.tipo') === 'success' ? 'bg-emerald-950/60 border-emerald-800 text-emerald-200' : (session('alerta.tipo') === 'danger' ? 'bg-red-950/60 border-red-800 text-red-200' : 'bg-blue-950/60 border-blue-800 text-blue-200') }}">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>{{ session('alerta.mensaje') }}</div>
            </div>
        @endif

        @yield('content')

        <div class="text-center mt-8 text-xs text-slate-500">
            &copy; {{ date('Y') }} {{ config('app.name') }}. Sistema Institucional Protegido.
        </div>
    </div>
</body>
</html>
