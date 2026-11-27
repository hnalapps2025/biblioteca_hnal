<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inicio') | {{ config('app.name', 'Biblioteca Hospital Nacional Arzobispo Loayza') }}</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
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
    <!-- Alpine.js -->
    <script defer src="/vendor/alpine.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-blue-600 selection:text-white" x-data="{ mobileMenu: false }">

    <!-- BARRA SUPERIOR INSTITUCIONAL -->
    <div class="bg-slate-900 text-slate-300 text-xs py-2 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Plataforma Oficial de Publicaciones y Consulta Digital</span>
            </div>
            <div class="hidden sm:flex items-center space-x-4">
                <span>Zona Horaria: America/Lima</span>
                <span class="text-slate-600">|</span>
                <span>Almacenamiento Seguro Privado</span>
            </div>
        </div>
    </div>

    <!-- ENCABEZADO Y NAVEGACIÓN PRINCIPAL -->
    <header class="bg-white/90 backdrop-blur-md sticky top-0 z-40 border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logotipo y Nombre Institucional -->
                <a href="{{ route('catalogo.index') }}" class="flex items-center space-x-3.5 group">
                    <img src="{{ asset('images/inicio_login.jpg') }}" alt="Logo Hospital Nacional Arzobispo Loayza" class="w-12 h-12 rounded-xl object-contain shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform duration-300 bg-white p-0.5">
                    <div>
                        <span class="block text-lg font-bold text-slate-900 tracking-tight leading-tight group-hover:text-blue-700 transition">Biblioteca HNAL</span>
                        <span class="block text-xs font-semibold text-blue-600 tracking-wider uppercase">Hospital Arzobispo Loayza</span>
                    </div>
                </a>

                <!-- Buscador rápido en barra -->
                <form action="{{ route('catalogo.buscar') }}" method="GET" class="hidden md:flex items-center flex-1 max-w-md mx-8">
                    <div class="relative w-full">
                        <input type="text" name="q" placeholder="Buscar por título, autor, editorial, ISBN..."
                            value="{{ request('q') }}"
                            class="w-full bg-slate-100 hover:bg-slate-50 focus:bg-white text-sm text-slate-900 border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 rounded-full pl-11 pr-4 py-2.5 transition">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                </form>

                <!-- Menú de Usuario y Navegación -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <nav class="hidden lg:flex items-center space-x-1">
                        <a href="{{ route('catalogo.index') }}" class="px-3.5 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('catalogo.index') ? 'text-blue-700 bg-blue-50 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }} transition">Inicio</a>
                        <a href="{{ route('catalogo.buscar') }}" class="px-3.5 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('catalogo.buscar') ? 'text-blue-700 bg-blue-50 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }} transition">Catálogo</a>
                        <a href="{{ route('pubmed.index') }}" class="px-3.5 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('pubmed.*') ? 'text-blue-700 bg-blue-50 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }} transition inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                            </svg>
                            <span>Investigación PubMed</span>
                            <span class="inline-block px-1.5 py-0.2 text-[9px] font-bold rounded-full bg-emerald-100 text-emerald-700 uppercase">NCBI</span>
                        </a>
                    </nav>

                    @auth
                        <!-- Dropdown de Usuario -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-3 p-1.5 pl-3 rounded-full hover:bg-slate-100 border border-slate-200 transition focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <span class="hidden sm:inline-block text-xs font-semibold text-slate-700 max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-700 to-cyan-500 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            </button>

                            <div x-show="open" @click.away="open = false" x-cloak
                                class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 transition transform origin-top-right">
                                <div class="px-4 py-2.5 border-b border-slate-100">
                                    <p class="text-xs text-slate-500">Sesión iniciada como</p>
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->full_name }}</p>
                                    <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold rounded-full {{ auth()->user()->isAdmin() ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ auth()->user()->role }}
                                    </span>
                                </div>

                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-sm text-purple-700 hover:bg-purple-50 font-medium transition">
                                        <svg class="w-4 h-4 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Panel Administrativo
                                    </a>
                                @endif

                                <a href="{{ route('pubmed.favoritos') }}" class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition">
                                    <svg class="w-4 h-4 mr-2.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    Mis Favoritos PubMed
                                </a>

                                <a href="{{ route('perfil.show') }}" class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition">
                                    <svg class="w-4 h-4 mr-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Mi Perfil y Seguridad
                                </a>

                                <div class="border-t border-slate-100 my-1"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                        <svg class="w-4 h-4 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Cerrar Sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-xl transition shadow-sm">
                            Iniciar Sesión
                        </a>
                    @endauth

                    <!-- Botón Menú Móvil -->
                    <button @click="mobileMenu = !mobileMenu" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menú Móvil Desplegable -->
        <div x-show="mobileMenu" @click.away="mobileMenu = false" x-cloak class="lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-4 space-y-2">
            <form action="{{ route('catalogo.buscar') }}" method="GET" class="mb-3">
                <input type="text" name="q" placeholder="Buscar libros, autores..."
                    class="w-full bg-slate-100 text-sm text-slate-900 border border-slate-200 rounded-xl px-4 py-2">
            </form>
            <a href="{{ route('catalogo.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-100">Inicio</a>
            <a href="{{ route('catalogo.buscar') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-100">Catálogo Completo</a>
            <a href="{{ route('pubmed.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-100 flex items-center justify-between">
                <span>Investigación PubMed</span>
                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-emerald-100 text-emerald-700">NCBI</span>
            </a>
            @auth
                <a href="{{ route('pubmed.favoritos') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-100">Mis Favoritos PubMed</a>
                <a href="{{ route('perfil.show') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-100">Mi Perfil</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-base font-bold text-purple-700 hover:bg-purple-50">Panel Administrativo</a>
                @endif
            @endauth
        </div>
    </header>

    <!-- MENSAJES DE ALERTA DEL SISTEMA -->
    @if(session('alerta'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full">
            <div class="p-4 rounded-xl border text-sm flex items-start gap-3 shadow-sm {{ session('alerta.tipo') === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : (session('alerta.tipo') === 'danger' ? 'bg-red-50 border-red-200 text-red-800' : (session('alerta.tipo') === 'warning' ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-blue-50 border-blue-200 text-blue-800')) }}">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="font-medium">{{ session('alerta.mensaje') }}</div>
            </div>
        </div>
    @endif

    <!-- CONTENIDO PRINCIPAL -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- PIE DE PÁGINA INSTITUCIONAL -->
    <footer class="bg-slate-900 text-slate-400 mt-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Columna 1: Presentación -->
                <div class="space-y-4 md:col-span-2">
                    <div class="flex items-center space-x-3 text-white">
                        <img src="{{ asset('images/inicio_login.jpg') }}" alt="Logo HNAL" class="w-10 h-10 rounded-xl object-contain bg-white p-0.5">
                        <span class="text-lg font-bold tracking-tight">{{ config('app.name') }}</span>
                    </div>
                    <p class="text-sm leading-relaxed text-slate-400 max-w-md">
                        Plataforma institucional de gestión y difusión del acervo bibliográfico, técnico y científico. Acceso autorizado para la comunidad institucional.
                    </p>
                </div>

                <!-- Columna 2: Enlaces Rápidos -->
                <div>
                    <h3 class="text-xs font-bold text-slate-200 tracking-wider uppercase mb-4">Navegación</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('catalogo.index') }}" class="hover:text-white transition">Inicio</a></li>
                        <li><a href="{{ route('catalogo.buscar') }}" class="hover:text-white transition">Búsqueda General</a></li>
                        <li><a href="{{ route('perfil.show') }}" class="hover:text-white transition">Mi Cuenta</a></li>
                    </ul>
                </div>

                <!-- Columna 3: Información de Seguridad -->
                <div>
                    <h3 class="text-xs font-bold text-slate-200 tracking-wider uppercase mb-4">Seguridad</h3>
                    <p class="text-xs text-slate-400 leading-relaxed mb-3">
                        Los documentos digitales cuentan con trazabilidad institucional y almacenamiento privado protegido.
                    </p>
                    <div class="inline-flex items-center space-x-2 text-xs text-blue-400 bg-blue-950/60 border border-blue-800/60 px-3 py-1.5 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        <span>Sesión Autenticada</span>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800 mt-10 pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.</p>
                <p class="mt-2 sm:mt-0">Desarrollado en Laravel 13 con Microsoft SQL Server</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
