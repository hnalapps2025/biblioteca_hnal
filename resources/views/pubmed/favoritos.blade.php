@extends('layouts.app')

@section('title', 'Mis Favoritos de Investigación PubMed')

@section('content')
<div class="bg-slate-900 text-white py-8 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/20 text-amber-300">
                    Biblioteca Personal
                </span>
                <span class="text-xs text-slate-400">Colección de Referencias Médicas</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Mis Artículos Científicos Favoritos</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">Referencias bibliográficas guardadas de PubMed para investigación y docencia clínica.</p>
        </div>

        <div>
            <a href="{{ route('pubmed.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition shadow-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Buscar más en PubMed
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if($favoritos->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($favoritos as $fav)
                @php
                    $article = $fav->article;
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2 text-xs">
                            <span class="font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md truncate max-w-[180px]">
                                {{ $article?->journal ?: 'Revista Médica' }}
                            </span>
                            <span class="font-mono text-[10px] text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                                PMID: {{ $fav->pmid }}
                            </span>
                        </div>

                        <h3 class="text-sm font-bold text-slate-900 line-clamp-2 leading-snug mb-2 hover:text-blue-600 transition">
                            <a href="{{ route('pubmed.show', $fav->pmid) }}">
                                {{ $article?->title ?: "Artículo PubMed #{$fav->pmid}" }}
                            </a>
                        </h3>

                        @if($article && $article->authors_string)
                            <p class="text-[11px] text-slate-500 italic mb-2 line-clamp-1">
                                {{ $article->authors_string }}
                            </p>
                        @endif

                        @if($article && $article->abstract)
                            <p class="text-xs text-slate-600 line-clamp-3 mb-4 leading-relaxed">
                                {{ $article->abstract }}
                            </p>
                        @endif

                        <div class="text-[10px] text-slate-400 mb-3">
                            Guardado el {{ $fav->created_at?->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <a href="{{ route('pubmed.show', $fav->pmid) }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold transition">
                            Consultar
                        </a>

                        <form method="POST" action="{{ route('pubmed.favorite.toggle') }}">
                            @csrf
                            <input type="hidden" name="pmid" value="{{ $fav->pmid }}">
                            <button type="submit"
                                    class="inline-flex items-center px-2.5 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold transition"
                                    title="Quitar de favoritos">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Quitar
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $favoritos->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center shadow-sm max-w-xl mx-auto">
            <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center mx-auto mb-4 border border-amber-100">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-1">Aún no tiene artículos favoritos guardados</h3>
            <p class="text-xs sm:text-sm text-slate-500 mb-6">
                Cuando realice búsquedas científicas en el módulo de PubMed, haga clic en el botón de estrella o "Guardar" para añadir referencias a su biblioteca personal.
            </p>
            <a href="{{ route('pubmed.index') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm">
                Ir a Investigar en PubMed
            </a>
        </div>
    @endif
</div>
@endsection
