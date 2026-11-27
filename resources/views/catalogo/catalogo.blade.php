@extends('layouts.app')

@section('title', 'Catálogo de Publicaciones')

@section('content')
<div class="bg-slate-900 text-white py-8 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Catálogo General de Publicaciones</h1>
        <p class="text-sm text-slate-400 mt-1">Consulte los títulos disponibles en el fondo bibliográfico institucional.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- SIDEBAR DE FILTROS -->
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm sticky top-28 space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Filtros de Búsqueda</h2>
                    @if(!empty(array_filter($filtros)))
                        <a href="{{ route('catalogo.buscar') }}" class="text-xs text-blue-600 hover:underline">Limpiar</a>
                    @endif
                </div>

                <form action="{{ route('catalogo.buscar') }}" method="GET" class="space-y-4">
                    <!-- Búsqueda textual -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Palabra Clave / Título</label>
                        <input type="text" name="q" value="{{ $filtros['q'] ?? '' }}" placeholder="Buscar..."
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>

                    <!-- Filtro Categoría -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Categoría</label>
                        <select name="categoria" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500">
                            <option value="">Todas las categorías</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat['id'] }}" {{ ($filtros['categoria'] ?? '') == $cat['id'] ? 'selected' : '' }}>
                                    {{ $cat['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtro Autor -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Autor</label>
                        <select name="autor" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500">
                            <option value="">Todos los autores</option>
                            @foreach($autores as $aut)
                                <option value="{{ $aut['id'] }}" {{ ($filtros['autor'] ?? '') == $aut['id'] ? 'selected' : '' }}>
                                    {{ $aut['last_name'] }}, {{ $aut['first_name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtro Editorial -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Editorial</label>
                        <select name="editorial" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500">
                            <option value="">Todas las editoriales</option>
                            @foreach($editoriales as $ed)
                                <option value="{{ $ed['id'] }}" {{ ($filtros['editorial'] ?? '') == $ed['id'] ? 'selected' : '' }}>
                                    {{ $ed['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtro Idioma -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Idioma</label>
                        <select name="idioma" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500">
                            <option value="">Todos los idiomas</option>
                            @foreach($idiomas as $idm)
                                <option value="{{ $idm['id'] }}" {{ ($filtros['idioma'] ?? '') == $idm['id'] ? 'selected' : '' }}>
                                    {{ $idm['name'] }} ({{ $idm['code'] }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtro Año -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Año de Publicación</label>
                        <input type="number" name="anio" value="{{ $filtros['anio'] ?? '' }}" placeholder="Ej. 2024"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500">
                    </div>

                    <!-- Ordenamiento -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Ordenar por</label>
                        <select name="orden" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500">
                            <option value="recientes" {{ ($filtros['orden'] ?? '') == 'recientes' ? 'selected' : '' }}>Más recientes</option>
                            <option value="titulo_asc" {{ ($filtros['orden'] ?? '') == 'titulo_asc' ? 'selected' : '' }}>Título (A-Z)</option>
                            <option value="titulo_desc" {{ ($filtros['orden'] ?? '') == 'titulo_desc' ? 'selected' : '' }}>Título (Z-A)</option>
                            <option value="populares" {{ ($filtros['orden'] ?? '') == 'populares' ? 'selected' : '' }}>Más consultados</option>
                            <option value="descargas" {{ ($filtros['orden'] ?? '') == 'descargas' ? 'selected' : '' }}>Más descargados</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-xl text-xs transition shadow-sm">
                        Aplicar Filtros
                    </button>
                </form>
            </div>
        </aside>

        <!-- RESULTADOS -->
        <main class="lg:col-span-3">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-4 mb-6 border-b border-slate-200 gap-2">
                <p class="text-sm text-slate-600">
                    Se encontraron <strong class="text-slate-900 font-bold">{{ $total }}</strong> publicación(es).
                </p>
                <span class="text-xs text-slate-400">Página {{ $paginador ? $paginador->currentPage() : 1 }} de {{ $paginador ? $paginador->lastPage() : 1 }}</span>
            </div>

            @if(empty($items) || count($items) === 0)
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-1">Sin coincidencias</h3>
                    <p class="text-sm text-slate-500 max-w-md mx-auto mb-6">
                        No se encontraron libros ni documentos digitales con los filtros seleccionados. Intente ampliar los criterios de búsqueda.
                    </p>
                    <a href="{{ route('catalogo.buscar') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-xs font-semibold rounded-xl hover:bg-blue-700 transition">
                        Ver todo el catálogo
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($items as $libro)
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

                                @if(!empty($libro['is_featured']))
                                    <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white shadow-sm">
                                        Destacado
                                    </span>
                                @endif
                            </div>

                            <!-- Contenido -->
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
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('libros.visor', $libro['id']) }}" class="text-xs font-semibold px-2.5 py-1 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg transition" title="Visualizar documento">
                                            Leer
                                        </a>
                                        <a href="{{ route('libros.descargar', $libro['id']) }}" class="text-xs font-semibold px-2.5 py-1 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-lg transition" title="Descargar PDF">
                                            PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Paginación -->
                @if($paginador && $paginador->hasPages())
                    <div class="mt-8">
                        {{ $paginador->appends($filtros)->links() }}
                    </div>
                @endif
            @endif
        </main>
    </div>
</div>
@endsection
