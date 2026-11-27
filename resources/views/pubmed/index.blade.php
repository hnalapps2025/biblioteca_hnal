@extends('layouts.app')

@section('title', 'Investigación Científica - PubMed')

@section('content')
<div class="bg-gradient-to-r from-slate-900 via-slate-800 to-blue-950 text-white py-10 border-b border-slate-800 shadow-inner"
     x-data="{ searching: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5 animate-pulse"></span>
                        API Oficial NCBI E-utilities
                    </span>
                    <span class="text-xs text-slate-400">National Center for Biotechnology Information / NLM</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white flex items-center gap-3">
                    <svg class="w-9 h-9 text-cyan-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                    Investigación Científica - PubMed
                </h1>
                <p class="text-sm sm:text-base text-slate-300 mt-2 max-w-3xl">
                    Consulte más de 36 millones de citas y resúmenes biomédicos de MEDLINE, revistas de ciencias de la salud y libros en línea para médicos, especialistas, residentes e investigadores hospitalarios.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('pubmed.favoritos') }}"
                   class="inline-flex items-center px-4 py-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-700 text-amber-300 font-semibold text-sm border border-slate-700 hover:border-amber-400/40 transition shadow-sm">
                    <svg class="w-4 h-4 mr-2 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    Mis Favoritos
                    <span class="ml-2 px-2 py-0.5 rounded-full text-xs bg-amber-400/20 text-amber-300 font-bold">
                        {{ count($userFavorites) }}
                    </span>
                </a>
            </div>
        </div>

        <!-- BARRA DE BÚSQUEDA PRINCIPAL -->
        <div class="mt-8">
            <form action="{{ route('pubmed.index') }}" method="GET" @submit="searching = true" class="relative">
                <div class="flex flex-col sm:flex-row gap-3 bg-white/10 backdrop-blur-md p-2 rounded-2xl border border-white/20 shadow-2xl">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" name="q" value="{{ $filtros['q'] }}"
                               placeholder="Ingrese palabras clave médicas, patología, fármaco o título (ej: diabetes mellitus, sepsis, rituximab)..."
                               class="w-full bg-white text-slate-900 placeholder-slate-400 text-sm sm:text-base font-medium rounded-xl pl-11 pr-4 py-3.5 border-0 focus:ring-2 focus:ring-blue-500 shadow-inner">
                    </div>

                    <!-- Campo de búsqueda (Título / Todos) -->
                    <select name="search_field"
                            class="bg-slate-800 text-slate-200 text-xs sm:text-sm font-medium rounded-xl px-4 py-3 border border-slate-700 focus:ring-2 focus:ring-blue-500">
                        <option value="all" {{ ($filtros['search_field'] ?? '') === 'all' ? 'selected' : '' }}>Todos los campos</option>
                        <option value="title" {{ ($filtros['search_field'] ?? '') === 'title' ? 'selected' : '' }}>Solo en el Título</option>
                    </select>

                    <button type="submit"
                            class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-bold text-sm sm:text-base shadow-lg shadow-blue-500/30 transition transform active:scale-95">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Buscar en PubMed
                    </button>
                </div>

                <!-- Mantener filtros actuales si se busca desde la barra -->
                @if(!empty($filtros['specialty']))
                    <input type="hidden" name="specialty" value="{{ $filtros['specialty'] }}">
                @endif
                @if(!empty($filtros['pub_type']))
                    <input type="hidden" name="pub_type" value="{{ $filtros['pub_type'] }}">
                @endif
                @if(!empty($filtros['sort']))
                    <input type="hidden" name="sort" value="{{ $filtros['sort'] }}">
                @endif
            </form>
        </div>

        <!-- ACCESOS RÁPIDOS POR ESPECIALIDAD MÉDICA HOSPITALARIA -->
        <div class="mt-6">
            <p class="text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                Especialidades Médicas Sugeridas:
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach($specialties as $key => $spec)
                    <a href="{{ route('pubmed.index', array_merge($filtros, ['specialty' => $filtros['specialty'] === $key ? '' : $key, 'page' => 1])) }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium transition {{ $filtros['specialty'] === $key ? 'bg-blue-600 text-white shadow-md shadow-blue-500/40 ring-2 ring-cyan-300' : 'bg-slate-800/80 hover:bg-slate-700 text-slate-300 border border-slate-700' }}">
                        {{ $spec['nombre'] }}
                        @if($filtros['specialty'] === $key)
                            <svg class="w-3 h-3 ml-1.5 text-cyan-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- CUERPO PRINCIPAL CON SIDEBAR DE FILTROS Y RESULTADOS -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{
         isFavorite(pmid) {
             return this.favorites.includes(String(pmid));
         },
         favorites: {{ json_encode(array_map('strval', $userFavorites)) }},
         async toggleFav(pmid) {
             try {
                 const token = document.querySelector('meta[name=csrf-token]').getAttribute('content');
                 const res = await fetch('{{ route('pubmed.favorite.toggle') }}', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'X-CSRF-TOKEN': token,
                         'Accept': 'application/json'
                     },
                     body: JSON.stringify({ pmid: String(pmid) })
                 });
                 const data = await res.json();
                 if (data.status === 'added') {
                     if (!this.favorites.includes(String(pmid))) {
                         this.favorites.push(String(pmid));
                     }
                 } else if (data.status === 'removed') {
                     this.favorites = this.favorites.filter(id => id !== String(pmid));
                 }
             } catch (err) {
                 console.error('Error toggling favorite:', err);
             }
         }
     }">

    <!-- ALERTA DE ERROR SI NCBI FALLA -->
    @if($errorMessage)
        <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 flex items-start gap-3 shadow-sm">
            <svg class="w-6 h-6 flex-shrink-0 text-red-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <div>
                <h3 class="font-bold text-sm">Aviso de Comunicación con NCBI PubMed</h3>
                <p class="text-xs text-red-700 mt-1">{{ $errorMessage }}</p>
                <p class="text-[11px] text-red-500 mt-2">Sugerencia: Verifique los términos de búsqueda o intente en unos momentos. Si el problema persiste, consulte al personal de biblioteca.</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- SIDEBAR DE FILTROS AVANZADOS -->
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm sticky top-28 space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filtros de Búsqueda
                    </h2>
                    @if(!empty(array_filter($filtros, fn($v) => $v !== '' && $v !== 'relevance' && $v !== 1 && $v !== 10 && $v !== 'all')))
                        <a href="{{ route('pubmed.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                            Limpiar
                        </a>
                    @endif
                </div>

                <form action="{{ route('pubmed.index') }}" method="GET" class="space-y-4">
                    <!-- Término de búsqueda -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Palabra Clave / Término</label>
                        <input type="text" name="q" value="{{ $filtros['q'] }}" placeholder="Ej: hypertension..."
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>

                    <!-- Filtro por Especialidad Médica -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Especialidad Médica</label>
                        <select name="specialty" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500">
                            <option value="">Todas las especialidades</option>
                            @foreach($specialties as $key => $spec)
                                <option value="{{ $key }}" {{ $filtros['specialty'] === $key ? 'selected' : '' }}>
                                    {{ $spec['nombre'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtro por Autor -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Autor Científico</label>
                        <input type="text" name="autor" value="{{ $filtros['autor'] }}" placeholder="Apellido o Iniciales (ej: Fauci AS)"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>

                    <!-- Filtro por Tipo de Publicación -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tipo de Publicación</label>
                        <select name="pub_type" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500">
                            <option value="">Cualquier tipo de artículo</option>
                            @foreach($pubTypes as $key => $pt)
                                <option value="{{ $key }}" {{ $filtros['pub_type'] === $key ? 'selected' : '' }}>
                                    {{ $pt['nombre'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtro por Rango Temporal / Año -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Fecha de Publicación</label>
                        <select name="rango_anios" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500 mb-2">
                            <option value="">Cualquier fecha</option>
                            <option value="1" {{ $filtros['rango_anios'] === '1' ? 'selected' : '' }}>Último año</option>
                            <option value="5" {{ $filtros['rango_anios'] === '5' ? 'selected' : '' }}>Últimos 5 años</option>
                            <option value="10" {{ $filtros['rango_anios'] === '10' ? 'selected' : '' }}>Últimos 10 años</option>
                        </select>

                        <div class="flex items-center gap-2">
                            <span class="text-[11px] text-slate-400">o Año:</span>
                            <input type="number" name="year" value="{{ $filtros['year'] }}" placeholder="Ej: 2024" min="1950" max="{{ date('Y') + 1 }}"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs text-slate-800 focus:border-blue-500">
                        </div>
                    </div>

                    <!-- Ordenamiento -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Criterio de Ordenamiento</label>
                        <select name="sort" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-blue-500">
                            @foreach($sortOptions as $key => $label)
                                <option value="{{ $key }}" {{ $filtros['sort'] === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Aplicar Filtros
                    </button>
                </form>

                <!-- Consejos de Búsqueda Médica -->
                <div class="pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-2">
                    <p class="font-semibold text-slate-700 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Sugerencias de Búsqueda:
                    </p>
                    <ul class="list-disc pl-4 space-y-1 text-[11px] text-slate-500">
                        <li>PubMed indexa literatura primordialmente en inglés.</li>
                        <li>Puede utilizar operadores booleanos como <strong>AND</strong>, <strong>OR</strong>, <strong>NOT</strong>.</li>
                        <li>Las comillas <code>"..."</code> buscan frases exactas.</li>
                    </ul>
                </div>
            </div>
        </aside>

        <!-- SECCIÓN DE RESULTADOS DE BÚSQUEDA -->
        <main class="lg:col-span-3">
            <!-- Barra superior con total de resultados e información -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-200 mb-6 gap-2">
                <div>
                    @if($hasSearched)
                        <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                            <span>Resultados de PubMed</span>
                            <span class="text-xs px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 font-extrabold">
                                {{ number_format($results['total']) }} encontrados
                            </span>
                        </h2>
                        @if($results['total'] > 0)
                            <p class="text-xs text-slate-500 mt-0.5">
                                Mostrando página {{ $results['page'] }} de {{ $results['total_pages'] }} ({{ count($results['articles']) }} en esta página)
                            </p>
                        @endif
                    @else
                        <h2 class="text-lg font-bold text-slate-900">
                            Exploración Científica Hospitalaria
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Realice una búsqueda o seleccione una especialidad para consultar publicaciones médicas oficiales.
                        </p>
                    @endif
                </div>

                @if(!empty($results['query_translation']))
                    <div class="text-[11px] text-slate-500 max-w-md text-right hidden md:block truncate" title="{{ $results['query_translation'] }}">
                        <span class="font-semibold text-slate-600">Traducción MeSH:</span> {{ $results['query_translation'] }}
                    </div>
                @endif
            </div>

            <!-- LISTADO DE ARTÍCULOS O ESTADOS VACÍOS -->
            @if(!empty($results['articles']))
                <div class="space-y-5">
                    @foreach($results['articles'] as $art)
                        <article class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-sm hover:shadow-md transition-shadow relative">
                            <!-- Metadatos superiores: Revista, Fecha, Open Access, PMID -->
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-md border border-blue-100/60">
                                        {{ $art['journal'] }}
                                    </span>
                                    <span class="text-slate-400">•</span>
                                    <span class="text-slate-600 font-medium">
                                        {{ $art['publication_date'] }}
                                    </span>

                                    @if($art['is_open_access'])
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <svg class="w-3 h-3 mr-1 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            Texto Libre (PMC)
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-mono font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">
                                        PMID: {{ $art['pmid'] }}
                                    </span>
                                    @if($art['doi'])
                                        <span class="text-[11px] font-mono text-slate-500 hidden sm:inline-block">
                                            DOI: {{ $art['doi'] }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- TÍTULO DEL ARTÍCULO -->
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug mb-2 hover:text-blue-600 transition">
                                <a href="{{ route('pubmed.show', $art['pmid']) }}">
                                    {{ $art['title'] }}
                                </a>
                            </h3>

                            <!-- AUTORES -->
                            @if(!empty($art['authors']))
                                <p class="text-xs text-slate-600 italic mb-3 flex items-center gap-1.5 flex-wrap">
                                    <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <span>{{ $art['authors_string'] }}</span>
                                </p>
                            @endif

                            <!-- EXTRACTO DEL RESUMEN CIENTÍFICO (ABSTRACT) -->
                            @if(!empty($art['abstract']))
                                <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100 text-xs text-slate-700 leading-relaxed mb-4">
                                    <p class="line-clamp-3">
                                        {{ $art['abstract'] }}
                                    </p>
                                </div>
                            @endif

                            <!-- BOTONES DE ACCIÓN PROFESIONALES -->
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100">
                                <div class="flex flex-wrap items-center gap-2">
                                    <!-- Botón Consultar Resumen Interno -->
                                    <a href="{{ route('pubmed.show', $art['pmid']) }}"
                                       class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold transition">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Consultar Resumen
                                    </a>

                                    <!-- Botón Ver artículo en PubMed Oficial -->
                                    <a href="{{ $art['pubmed_url'] }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition"
                                       title="Abrir en el portal oficial de PubMed (NIH/NLM)">
                                        <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                        Ver en PubMed
                                    </a>

                                    @if($art['is_open_access'] && $art['full_text_url'])
                                        <!-- Enlace directo a PMC -->
                                        <a href="{{ $art['full_text_url'] }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition">
                                            <svg class="w-4 h-4 mr-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                            </svg>
                                            Texto Completo Libre (PMC)
                                        </a>
                                    @endif
                                </div>

                                <!-- Botón Favorito Interactivo -->
                                <div>
                                    <button type="button"
                                            @click="toggleFav('{{ $art['pmid'] }}')"
                                            class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold transition border"
                                            :class="isFavorite('{{ $art['pmid'] }}')
                                                ? 'bg-amber-50 border-amber-300 text-amber-700 hover:bg-amber-100'
                                                : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-amber-600'">
                                        <svg class="w-4 h-4 mr-1.5 transition-colors"
                                             :class="isFavorite('{{ $art['pmid'] }}') ? 'text-amber-500 fill-amber-500' : 'text-slate-400 fill-none'"
                                             stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                        </svg>
                                        <span x-text="isFavorite('{{ $art['pmid'] }}') ? 'En Favoritos' : 'Guardar'"></span>
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- PAGINACIÓN DE RESULTADOS -->
                @if($results['total_pages'] > 1)
                    <div class="mt-8 flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-slate-200 sm:px-6 shadow-sm">
                        <div class="flex flex-1 justify-between sm:hidden">
                            @if($results['page'] > 1)
                                <a href="{{ route('pubmed.index', array_merge($filtros, ['page' => $results['page'] - 1])) }}"
                                   class="relative inline-flex items-center px-4 py-2 border border-slate-300 text-xs font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50">
                                    Anterior
                                </a>
                            @else
                                <span class="opacity-50 text-xs text-slate-400 py-2">Anterior</span>
                            @endif

                            @if($results['page'] < $results['total_pages'])
                                <a href="{{ route('pubmed.index', array_merge($filtros, ['page' => $results['page'] + 1])) }}"
                                   class="relative ml-3 inline-flex items-center px-4 py-2 border border-slate-300 text-xs font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50">
                                    Siguiente
                                </a>
                            @endif
                        </div>

                        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs text-slate-600">
                                    Página <strong class="font-bold text-slate-900">{{ $results['page'] }}</strong> de <strong class="font-bold text-slate-900">{{ number_format($results['total_pages']) }}</strong>
                                    (Total: {{ number_format($results['total']) }} artículos)
                                </p>
                            </div>

                            <nav class="relative z-0 inline-flex rounded-xl shadow-sm -space-x-px" aria-label="Pagination">
                                {{-- Botón Anterior --}}
                                @if($results['page'] > 1)
                                    <a href="{{ route('pubmed.index', array_merge($filtros, ['page' => $results['page'] - 1])) }}"
                                       class="relative inline-flex items-center px-3 py-2 rounded-l-xl border border-slate-300 bg-white text-xs font-medium text-slate-500 hover:bg-slate-50">
                                        &larr; Anterior
                                    </a>
                                @endif

                                {{-- Números de página inteligentes --}}
                                @php
                                    $startPage = max(1, $results['page'] - 2);
                                    $endPage = min($results['total_pages'], $results['page'] + 2);
                                @endphp

                                @if($startPage > 1)
                                    <a href="{{ route('pubmed.index', array_merge($filtros, ['page' => 1])) }}"
                                       class="relative inline-flex items-center px-3.5 py-2 border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">1</a>
                                    @if($startPage > 2)
                                        <span class="relative inline-flex items-center px-3 py-2 border border-slate-300 bg-slate-50 text-xs font-medium text-slate-400">...</span>
                                    @endif
                                @endif

                                @for($p = $startPage; $p <= $endPage; $p++)
                                    @if($p == $results['page'])
                                        <span class="relative inline-flex items-center px-3.5 py-2 border border-blue-500 bg-blue-50 text-xs font-bold text-blue-700 z-10">{{ $p }}</span>
                                    @else
                                        <a href="{{ route('pubmed.index', array_merge($filtros, ['page' => $p])) }}"
                                           class="relative inline-flex items-center px-3.5 py-2 border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">{{ $p }}</a>
                                    @endif
                                @endfor

                                @if($endPage < $results['total_pages'])
                                    @if($endPage < $results['total_pages'] - 1)
                                        <span class="relative inline-flex items-center px-3 py-2 border border-slate-300 bg-slate-50 text-xs font-medium text-slate-400">...</span>
                                    @endif
                                    <a href="{{ route('pubmed.index', array_merge($filtros, ['page' => $results['total_pages']])) }}"
                                       class="relative inline-flex items-center px-3.5 py-2 border border-slate-300 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50">{{ $results['total_pages'] }}</a>
                                @endif

                                {{-- Botón Siguiente --}}
                                @if($results['page'] < $results['total_pages'])
                                    <a href="{{ route('pubmed.index', array_merge($filtros, ['page' => $results['page'] + 1])) }}"
                                       class="relative inline-flex items-center px-3 py-2 rounded-r-xl border border-slate-300 bg-white text-xs font-medium text-slate-500 hover:bg-slate-50">
                                        Siguiente &rarr;
                                    </a>
                                @endif
                            </nav>
                        </div>
                    </div>
                @endif

            @elseif($hasSearched)
                <!-- ESTADO: BÚSQUEDA SIN RESULTADOS -->
                <div class="bg-white rounded-3xl border border-slate-200 p-10 text-center shadow-sm">
                    <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center mx-auto mb-4 border border-amber-100">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">No se encontraron artículos científicos en PubMed</h3>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto mb-6">
                        No se obtuvieron coincidencias para los criterios ingresados. La terminología biomédica de PubMed responde mejor con descriptores en inglés (MeSH).
                    </p>
                    <div class="inline-flex flex-col sm:flex-row gap-2">
                        <a href="{{ route('pubmed.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                            Reiniciar Filtros
                        </a>
                        <a href="{{ route('pubmed.index', ['specialty' => 'medicina_interna']) }}" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition">
                            Ver Medicina Interna
                        </a>
                    </div>
                </div>

            @else
                <!-- ESTADO INICIAL: BIENVENIDA Y ORIENTACIÓN MÉDICA -->
                <div class="bg-gradient-to-br from-white to-blue-50/50 rounded-3xl border border-blue-100 p-8 sm:p-12 shadow-sm text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-blue-700 to-cyan-500 text-white flex items-center justify-center mx-auto mb-5 shadow-lg shadow-blue-500/25">
                        <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>

                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-3 tracking-tight">
                        Repositorio de Evidencia Científica Hospitalaria
                    </h3>
                    <p class="text-sm text-slate-600 max-w-xl mx-auto mb-8">
                        Acceda a la literatura biomédica mundial indexada por la Biblioteca Nacional de Medicina de los EE. UU. (NLM). Busque guías clínicas, ensayos controlados, metaanálisis y revisiones sistemáticas.
                    </p>

                    <!-- Tarjetas de Características del Módulo -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-left max-w-3xl mx-auto">
                        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                            <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center mb-2 font-bold text-xs">
                                01
                            </div>
                            <h4 class="font-bold text-xs text-slate-900 mb-1">NCBI E-utilities</h4>
                            <p class="text-[11px] text-slate-500">Conexión directa en tiempo real con los servidores oficiales de ESearch, ESummary, EFetch y ELink.</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center mb-2 font-bold text-xs">
                                02
                            </div>
                            <h4 class="font-bold text-xs text-slate-900 mb-1">PubMed Central (PMC)</h4>
                            <p class="text-[11px] text-slate-500">Detección y enlaces directos a publicaciones verificadas de texto completo legal y gratuito.</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                            <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center mb-2 font-bold text-xs">
                                03
                            </div>
                            <h4 class="font-bold text-xs text-slate-900 mb-1">Favoritos de Investigación</h4>
                            <p class="text-[11px] text-slate-500">Guarde referencias científicas para sus sesiones clínicas, comités o docencia médica.</p>
                        </div>
                    </div>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
