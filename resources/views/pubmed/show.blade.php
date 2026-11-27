@extends('layouts.app')

@section('title', $article['title'])

@section('content')
<!-- BREADCRUMBS INSTITUCIONALES -->
<div class="bg-white border-b border-slate-200 py-3">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-xs text-slate-500 space-x-2">
            <a href="{{ route('catalogo.index') }}" class="hover:text-blue-600">Inicio</a>
            <span>/</span>
            <a href="{{ route('pubmed.index') }}" class="hover:text-blue-600">Investigación PubMed</a>
            <span>/</span>
            <span class="text-slate-800 font-medium truncate max-w-sm">{{ $article['title'] }}</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{
         isFav: {{ $isFavorite ? 'true' : 'false' }},
         loadingFav: false,
         async toggleFavorite() {
             this.loadingFav = true;
             try {
                 const token = document.querySelector('meta[name=csrf-token]').getAttribute('content');
                 const res = await fetch('{{ route('pubmed.favorite.toggle') }}', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'X-CSRF-TOKEN': token,
                         'Accept': 'application/json'
                     },
                     body: JSON.stringify({ pmid: '{{ $article['pmid'] }}' })
                 });
                 const data = await res.json();
                 if (data.status === 'added') {
                     this.isFav = true;
                 } else if (data.status === 'removed') {
                     this.isFav = false;
                 }
             } catch (e) {
                 console.error('Error al cambiar favorito:', e);
             } finally {
                 this.loadingFav = false;
             }
         }
     }">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- COLUMNA PRINCIPAL (ARTÍCULO, ABSTRACT, AFILIACIONES) -->
        <main class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm">
                <!-- CABECERA: Badges e Identificadores -->
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                            {{ $article['journal'] }}
                        </span>
                        @if($article['is_open_access'])
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                <svg class="w-3.5 h-3.5 mr-1 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                Acceso Abierto Verificado (PMC)
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 text-xs font-mono text-slate-500">
                        <span class="bg-slate-100 px-2.5 py-1 rounded-lg">PMID: <strong>{{ $article['pmid'] }}</strong></span>
                        @if($article['doi'])
                            <span class="bg-slate-100 px-2.5 py-1 rounded-lg hidden sm:inline-block">DOI: {{ $article['doi'] }}</span>
                        @endif
                    </div>
                </div>

                <!-- TÍTULO COMPLETO -->
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight mt-5 mb-4">
                    {{ $article['title'] }}
                </h1>

                <!-- AUTORES Y AFILIACIONES -->
                @if(!empty($article['authors']))
                    <div class="mb-6">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Autores de la Publicación</h2>
                        <p class="text-sm text-slate-800 font-medium leading-relaxed">
                            {{ $article['authors_string'] }}
                        </p>

                        @if(!empty($article['affiliations']))
                            <div class="mt-3 p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-600 space-y-1.5" x-data="{ showAllAff: false }">
                                <div class="font-semibold text-slate-700 flex items-center justify-between">
                                    <span>Afiliaciones Institucionales:</span>
                                    @if(count($article['affiliations']) > 1)
                                        <button type="button" @click="showAllAff = !showAllAff" class="text-blue-600 hover:underline text-[11px]">
                                            <span x-text="showAllAff ? 'Ver menos' : 'Ver todas (' + {{ count($article['affiliations']) }} + ')'"></span>
                                        </button>
                                    @endif
                                </div>
                                <p class="text-slate-500 leading-normal" x-show="!showAllAff">
                                    {{ $article['affiliations'][0] }}
                                </p>
                                <div x-show="showAllAff" x-cloak class="space-y-1 text-slate-500 leading-normal">
                                    @foreach($article['affiliations'] as $aff)
                                        <p class="border-b border-slate-100 pb-1 last:border-0">• {{ $aff }}</p>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- RESUMEN CIENTÍFICO (ABSTRACT) -->
                <div class="mt-6 pt-6 border-t border-slate-100">
                    <h2 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Resumen Científico (Abstract)
                    </h2>

                    @if(!empty($article['abstract_sections']) && count($article['abstract_sections']) > 1)
                        <!-- Abstract estructurado oficial -->
                        <div class="space-y-4">
                            @foreach($article['abstract_sections'] as $section)
                                <div class="bg-slate-50/70 p-4 rounded-2xl border border-slate-100">
                                    @if($section['label'])
                                        <h3 class="text-xs font-bold text-blue-900 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                            {{ $section['label'] }}
                                        </h3>
                                    @endif
                                    <p class="text-sm text-slate-700 leading-relaxed text-justify">
                                        {{ $section['text'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @elseif(!empty($article['abstract']))
                        <!-- Abstract continuo estándar -->
                        <div class="bg-slate-50/70 p-5 rounded-2xl border border-slate-100 text-sm text-slate-700 leading-relaxed text-justify">
                            <p class="whitespace-pre-line">{{ $article['abstract'] }}</p>
                        </div>
                    @else
                        <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-center">
                            <svg class="w-8 h-8 text-amber-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="font-semibold text-sm">Resumen no suministrado en el registro oficial de PubMed</p>
                            <p class="text-xs text-amber-700 mt-1">Consulte el enlace oficial de PubMed o la página de la editorial para acceder a la descripción completa.</p>
                        </div>
                    @endif
                </div>

                <!-- TÉRMINOS MeSH Y PALABRAS CLAVE MÉDICAS -->
                @if(!empty($article['mesh_terms']))
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Términos Médicos Indexados (MeSH Headings)</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($article['mesh_terms'] as $mesh)
                                <a href="{{ route('pubmed.index', ['q' => '"' . $mesh . '"[MeSH]']) }}"
                                   class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-700 transition">
                                    {{ $mesh }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- ARTÍCULOS RELACIONADOS (NCBI ELink: pubmed_pubmed) -->
            @if(!empty($article['related_articles']))
                <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-sm">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                        <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                            </svg>
                            Artículos Científicos Relacionados en PubMed
                        </h2>
                        <span class="text-[11px] text-slate-400 font-mono">NCBI ELink</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($article['related_articles'] as $rel)
                            <a href="{{ route('pubmed.show', $rel['pmid']) }}"
                               class="group block p-4 rounded-2xl bg-slate-50 hover:bg-blue-50/60 border border-slate-100 hover:border-blue-200 transition">
                                <span class="text-[11px] font-bold text-blue-700 block mb-1 truncate">{{ $rel['journal'] }} ({{ $rel['publication_date'] }})</span>
                                <h3 class="text-xs font-semibold text-slate-900 group-hover:text-blue-700 line-clamp-2 leading-snug">
                                    {{ $rel['title'] }}
                                </h3>
                                <span class="text-[10px] text-slate-400 font-mono mt-2 block">PMID: {{ $rel['pmid'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </main>

        <!-- COLUMNA LATERAL (ACCIONES, TEXTO COMPLETO, CITAS, METADATOS) -->
        <aside class="lg:col-span-4 space-y-6">
            <!-- CAJA PRINCIPAL DE ACCIONES -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm sticky top-28 space-y-5">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider pb-3 border-b border-slate-100">
                    Opciones de Acceso y Consulta
                </h2>

                <!-- BOTÓN FAVORITO DINÁMICO -->
                <button type="button"
                        @click="toggleFavorite()"
                        :disabled="loadingFav"
                        class="w-full flex items-center justify-center py-3 px-4 rounded-2xl font-bold text-sm transition transform active:scale-95 shadow-sm border"
                        :class="isFav ? 'bg-amber-50 border-amber-300 text-amber-800 hover:bg-amber-100' : 'bg-slate-900 border-transparent text-white hover:bg-slate-800'">
                    <svg class="w-5 h-5 mr-2 transition-colors"
                         :class="isFav ? 'text-amber-500 fill-amber-500' : 'text-slate-400 fill-none'"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                    <span x-text="isFav ? 'Quitar de Mis Favoritos' : 'Guardar en Favoritos'"></span>
                </button>

                <!-- ENLACE EXTERNO A PUBMED -->
                <a href="{{ $article['pubmed_url'] }}" target="_blank" rel="noopener noreferrer"
                   class="w-full flex items-center justify-center py-3 px-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/25 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    Ver en PubMed (Oficial)
                </a>

                <!-- DISPONIBILIDAD DE TEXTO COMPLETO LEGAL (Requisito 5) -->
                <div class="pt-2">
                    @if($article['is_open_access'] && $article['pmc_id'])
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 space-y-2">
                            <div class="flex items-center gap-1.5 font-bold text-emerald-800">
                                <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span>Texto Completo Gratuito (Open Access)</span>
                            </div>
                            <p class="text-[11px] text-emerald-700 leading-normal">
                                Este artículo se encuentra disponible legalmente en texto completo a través de PubMed Central.
                            </p>
                            <a href="{{ $article['full_text_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center w-full px-3 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl text-xs transition shadow-sm">
                                Leer Texto Completo en PMC ({{ $article['pmc_id'] }}) &rarr;
                            </a>
                        </div>
                    @else
                        <!-- AVISO INSTITUCIONAL DE LICENCIA Y ACCESO CERRADO -->
                        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-2">
                            <div class="flex items-center gap-1.5 font-bold text-amber-800">
                                <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                <span>Acceso Editorial / Institucional</span>
                            </div>
                            <p class="text-[11px] text-amber-700 leading-normal">
                                El acceso al texto completo depende de la suscripción editorial de la revista o del convenio de licencias del hospital. No todo el contenido de PubMed es de descarga libre.
                            </p>
                            @if($article['doi_url'])
                                <a href="{{ $article['doi_url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center w-full px-3 py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-xl text-xs transition">
                                    Consultar en Editorial vía DOI &rarr;
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- FICHA TÉCNICA BIBLIOGRÁFICA -->
                <div class="pt-4 border-t border-slate-100 text-xs space-y-2.5 text-slate-600">
                    <h3 class="font-bold text-slate-800">Ficha Bibliográfica</h3>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">Revista:</span>
                        <span class="font-medium text-slate-800 text-right max-w-[180px] truncate" title="{{ $article['journal'] }}">{{ $article['journal'] }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">Fecha:</span>
                        <span class="font-medium text-slate-800">{{ $article['publication_date'] }}</span>
                    </div>
                    @if($article['volume'])
                        <div class="flex justify-between py-1 border-b border-slate-50">
                            <span class="text-slate-400">Volumen / Número:</span>
                            <span class="font-medium text-slate-800">Vol. {{ $article['volume'] }} @if($article['issue'])(N° {{ $article['issue'] }})@endif</span>
                        </div>
                    @endif
                    @if($article['pages'])
                        <div class="flex justify-between py-1 border-b border-slate-50">
                            <span class="text-slate-400">Páginas:</span>
                            <span class="font-medium text-slate-800">{{ $article['pages'] }}</span>
                        </div>
                    @endif
                    @if($article['doi'])
                        <div class="flex justify-between py-1 border-b border-slate-50">
                            <span class="text-slate-400">DOI:</span>
                            <span class="font-medium font-mono text-[11px] text-blue-700 truncate max-w-[180px]" title="{{ $article['doi'] }}">{{ $article['doi'] }}</span>
                        </div>
                    @endif
                </div>

                <!-- EXPORTAR CITA -->
                <div class="pt-4 border-t border-slate-100">
                    <h3 class="font-bold text-xs text-slate-800 mb-2">Exportar Cita Médica</h3>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('pubmed.cita', [$article['pmid'], 'apa']) }}" target="_blank"
                           class="py-2 px-3 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                            Formato APA
                        </a>
                        <a href="{{ route('pubmed.cita', [$article['pmid'], 'ris']) }}"
                           class="py-2 px-3 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                            Descargar RIS
                        </a>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
