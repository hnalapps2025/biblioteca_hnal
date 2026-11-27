@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<!-- SECCIÓN HERO CON BANNERS INSTITUCIONALES -->
@if(!empty($banners) && count($banners) > 0)
    <section class="relative bg-slate-900 text-white overflow-hidden py-12 lg:py-20" x-data="{ current: 0, total: {{ count($banners) }} }"
        x-init="setInterval(() => { current = (current + 1) % total }, 7000)">
        <!-- Fondo decorativo -->
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-900/90 to-blue-950/80 z-10"></div>
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-600/30 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
            @foreach($banners as $index => $banner)
                <div x-show="current === {{ $index }}" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                    class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center" style="{{ $index === 0 ? '' : 'display:none;' }}">
                    <div class="lg:col-span-7 space-y-5">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-cyan-300 border border-blue-400/30">
                            Novedad Institucional
                        </span>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight">
                            {{ $banner['title'] }}
                        </h1>
                        <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl">
                            {{ $banner['description'] }}
                        </p>
                        @if(!empty($banner['button_url']))
                            <div class="pt-2">
                                <a href="{{ $banner['button_url'] }}" class="inline-flex items-center px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-semibold text-sm shadow-lg shadow-blue-500/25 transition transform hover:-translate-y-0.5">
                                    {{ $banner['button_text'] ?: 'Ver Publicación' }}
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="lg:col-span-5 flex justify-center">
                        @if(!empty($banner['image_path']))
                            <img src="{{ Storage::url($banner['image_path']) }}" alt="{{ $banner['title'] }}"
                                class="w-full max-w-md h-64 sm:h-80 object-cover rounded-2xl shadow-2xl border border-slate-700/60 transform rotate-1 hover:rotate-0 transition duration-500">
                        @else
                            <div class="w-full max-w-md h-64 bg-slate-800/80 rounded-2xl flex items-center justify-center border border-slate-700">
                                <svg class="w-20 h-20 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            <!-- Indicadores de Banners -->
            @if(count($banners) > 1)
                <div class="flex justify-center space-x-2 mt-8">
                    @foreach($banners as $index => $b)
                        <button @click="current = {{ $index }}" class="w-2.5 h-2.5 rounded-full transition-all"
                            :class="current === {{ $index }} ? 'bg-cyan-400 w-8' : 'bg-slate-700 hover:bg-slate-600'"></button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@else
    <!-- Hero por defecto si no hay banners cargados -->
    <section class="bg-gradient-to-b from-slate-900 to-slate-850 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-300 border border-blue-500/30">
                Repositorio Digital Institucional
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">Biblioteca Hospital Nacional Arzobispo Loayza</h1>
            <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto">
                Explore libros electrónicos, manuales, guías y documentos técnicos institucionales disponibles para su visualización y descarga.
            </p>
        </div>
    </section>
@endif

<!-- BUSCADOR CENTRAL DESTACADO -->
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-7 relative z-30">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200/80 p-3 sm:p-4">
        <form action="{{ route('catalogo.buscar') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <input type="text" name="q" placeholder="¿Qué publicación, autor, tema o ISBN busca hoy?..."
                    class="w-full bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 rounded-xl pl-12 pr-4 py-3 text-sm text-slate-900 transition placeholder-slate-400">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <select name="categoria" class="bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-xl px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                <option value="">Todas las Categorías</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat['id'] }}">{{ $cat['name'] }}</option>
                @endforeach
            </select>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl text-sm transition shadow-md shadow-blue-600/20 flex items-center justify-center space-x-2">
                <span>Buscar</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </button>
        </form>
    </div>
</section>

<!-- CATEGORÍAS INSTITUCIONALES -->
@if(!empty($categorias) && count($categorias) > 0)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex justify-between items-end mb-8">
            <div>
                <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Exploración Temática</span>
                <h2 class="text-2xl font-bold text-slate-900 mt-1">Categorías Principales</h2>
            </div>
            <a href="{{ route('catalogo.buscar') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center">
                Ver todas <span class="ml-1">&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($categorias as $cat)
                <a href="{{ route('catalogo.buscar', ['categoria' => $cat['id']]) }}"
                    class="group bg-white rounded-2xl p-4 border border-slate-200/80 hover:border-blue-400 hover:shadow-lg hover:shadow-blue-500/5 transition text-center flex flex-col items-center">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-3 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition truncate w-full">{{ $cat['name'] }}</h3>
                    <span class="text-xs text-slate-400 mt-1">{{ $cat['books_count'] ?? 0 }} publicaciones</span>
                </a>
            @endforeach
        </div>
    </section>
@endif

<!-- LIBROS DESTACADOS -->
@if(!empty($destacados) && count($destacados) > 0)
    <section class="bg-slate-100/70 py-14 border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Recomendados</span>
                    <h2 class="text-2xl font-bold text-slate-900 mt-1">Publicaciones Destacadas</h2>
                </div>
                <a href="{{ route('catalogo.buscar') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center">
                    Ver catálogo completo <span class="ml-1">&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                @foreach($destacados as $libro)
                    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl transition group flex flex-col">
                        <!-- Portada -->
                        <div class="relative aspect-[3/4] bg-slate-100 overflow-hidden">
                            @if(!empty($libro['cover_path']))
                                <img src="{{ Storage::url($libro['cover_path']) }}" alt="{{ $libro['title'] }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-b from-slate-200 to-slate-300 text-slate-500">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                            @endif

                            <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white shadow-sm">
                                Destacado
                            </span>
                        </div>

                        <!-- Info -->
                        <div class="p-4 flex flex-col flex-1">
                            <span class="text-[11px] font-semibold text-blue-600 truncate mb-1">
                                {{ collect($libro['categories'] ?? [])->pluck('name')->join(', ') ?: 'General' }}
                            </span>
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition line-clamp-2 leading-snug flex-1">
                                <a href="{{ route('libros.show', $libro['slug']) }}">{{ $libro['title'] }}</a>
                            </h3>
                            <p class="text-xs text-slate-500 mt-2 truncate">
                                {{ collect($libro['authors'] ?? [])->map(fn($a) => trim($a['first_name'].' '.$a['last_name']))->join(', ') ?: 'Autor institucional' }}
                            </p>

                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-400">{{ $libro['publication_year'] ?? 'S/A' }}</span>
                                <a href="{{ route('libros.show', $libro['slug']) }}" class="text-blue-600 font-bold hover:underline">
                                    Ver Ficha &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<!-- NOVEDADES Y PUBLICACIONES RECIENTES -->
@if(!empty($recientes) && count($recientes) > 0)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex justify-between items-end mb-8">
            <div>
                <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Incorporaciones</span>
                <h2 class="text-2xl font-bold text-slate-900 mt-1">Publicaciones Recientes</h2>
            </div>
            <a href="{{ route('catalogo.buscar') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center">
                Ver todas <span class="ml-1">&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($recientes as $libro)
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm hover:shadow-lg transition flex space-x-4 group">
                    <div class="w-24 h-32 flex-shrink-0 bg-slate-100 rounded-xl overflow-hidden relative">
                        @if(!empty($libro['cover_path']))
                            <img src="{{ Storage::url($libro['cover_path']) }}" alt="{{ $libro['title'] }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-slate-200 text-slate-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 flex flex-col justify-between py-0.5">
                        <div>
                            <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">
                                {{ $libro['document_type'] ?? 'LIBRO' }}
                            </span>
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition line-clamp-2 mt-0.5">
                                <a href="{{ route('libros.show', $libro['slug']) }}">{{ $libro['title'] }}</a>
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-1">
                                {{ collect($libro['authors'] ?? [])->map(fn($a) => trim($a['first_name'].' '.$a['last_name']))->join(', ') ?: 'Autor institucional' }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between text-xs pt-2">
                            <span class="text-slate-400">{{ $libro['publication_year'] ?? '' }}</span>
                            <a href="{{ route('libros.show', $libro['slug']) }}" class="text-blue-600 font-semibold hover:underline">
                                Consultar
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif

<!-- GUÍAS Y MANUALES INSTITUCIONALES -->
@if(!empty($guias) && count($guias) > 0)
    <section class="bg-slate-900 text-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <span class="text-xs font-bold text-cyan-400 uppercase tracking-wider">Documentación de Apoyo</span>
                <h2 class="text-2xl font-bold text-white mt-1">Guías y Manuales Institucionales</h2>
                <p class="text-sm text-slate-400 mt-1">Documentos oficiales, reglamentos y guías técnicas de libre descarga para la comunidad.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($guias as $guia)
                    <div class="bg-slate-800/80 rounded-2xl border border-slate-700/80 p-5 flex flex-col justify-between hover:border-cyan-500/50 transition">
                        <div>
                            <div class="flex items-center justify-between text-xs text-slate-400 mb-2">
                                <span class="px-2 py-0.5 rounded-full bg-cyan-950 text-cyan-300 border border-cyan-800/40 text-[10px] font-bold">
                                    {{ $guia['category']['name'] ?? 'Guía Oficial' }}
                                </span>
                                <span>PDF</span>
                            </div>
                            <h3 class="text-base font-bold text-white leading-snug mb-2">{{ $guia['title'] }}</h3>
                            <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                                {{ $guia['description'] ?: 'Documento normativo institucional para consulta y descarga.' }}
                            </p>
                        </div>

                        <div class="mt-5 pt-3 border-t border-slate-700/60 flex items-center justify-between">
                            <span class="text-xs text-slate-400">{{ number_format(($guia['file_size_bytes'] ?? 0) / 1024 / 1024, 2) }} MB</span>
                            <a href="{{ route('guias.descargar', $guia['id']) }}"
                                class="inline-flex items-center text-xs font-semibold text-cyan-400 hover:text-cyan-300">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                Descargar Guía
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
