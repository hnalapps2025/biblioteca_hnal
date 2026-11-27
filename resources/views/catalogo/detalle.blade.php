@extends('layouts.app')

@section('title', $libro->title)

@section('content')
<!-- BREADCRUMBS -->
<div class="bg-white border-b border-slate-200 py-3">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-xs text-slate-500 space-x-2">
            <a href="{{ route('catalogo.index') }}" class="hover:text-blue-600">Inicio</a>
            <span>/</span>
            <a href="{{ route('catalogo.buscar') }}" class="hover:text-blue-600">Catálogo</a>
            <span>/</span>
            <span class="text-slate-800 font-medium truncate max-w-xs">{{ $libro->title }}</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-10 shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
            <!-- COLUMNA IZQUIERDA: PORTADA Y ACCIONES -->
            <div class="lg:col-span-4 flex flex-col items-center">
                <div class="w-full max-w-xs aspect-[3/4] bg-slate-100 rounded-2xl overflow-hidden shadow-2xl border border-slate-200 relative mb-6">
                    @if($libro->cover_path)
                        <img src="{{ Storage::url($libro->cover_path) }}" alt="{{ $libro->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-tr from-slate-200 to-slate-300 text-slate-500 p-6 text-center">
                            <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <span class="text-xs font-semibold">{{ $libro->title }}</span>
                        </div>
                    @endif

                    <!-- Estado -->
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-bold {{ $libro->status === 'ACTIVO' ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }} shadow-md">
                        {{ $libro->status }}
                    </span>
                </div>

                <!-- BOTONES DE ACCIÓN PRINCIPALES -->
                <div class="w-full max-w-xs space-y-3">
                    <a href="{{ route('libros.visor', $libro->id) }}"
                        class="w-full flex items-center justify-center py-3 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-bold text-sm shadow-lg shadow-blue-500/25 transition transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        Visualizar Publicación
                    </a>

                    <!-- BOTÓN DE DESCARGA INSTITUCIONAL (Requisito 5.3) -->
                    <a href="{{ route('libros.descargar', $libro->id) }}"
                        class="w-full flex items-center justify-center py-3 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm shadow-md transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Descargar Documento PDF
                    </a>
                </div>

                <div class="w-full max-w-xs mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-500 space-y-2">
                    <div class="flex justify-between">
                        <span>Consultas registradas:</span>
                        <strong class="text-slate-800">{{ $libro->views_count }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Descargas autorizadas:</span>
                        <strong class="text-slate-800">{{ $libro->downloads_count }}</strong>
                    </div>
                    @if($libro->file_size_bytes)
                        <div class="flex justify-between">
                            <span>Tamaño de archivo:</span>
                            <strong class="text-slate-800">{{ number_format($libro->file_size_bytes / 1024 / 1024, 2) }} MB</strong>
                        </div>
                    @endif
                </div>
            </div>

            <!-- COLUMNA DERECHA: FICHA TÉCNICA Y DETALLES -->
            <div class="lg:col-span-8 flex flex-col justify-between">
                <div>
                    <!-- Tipo y Categorías -->
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-blue-100 text-blue-700 uppercase tracking-wide">
                            {{ $libro->document_type }}
                        </span>
                        @foreach($libro->categories as $categoria)
                            <a href="{{ route('catalogo.buscar', ['categoria' => $categoria->id]) }}"
                                class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                {{ $categoria->name }}
                            </a>
                        @endforeach
                    </div>

                    <!-- Título -->
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight mb-4">
                        {{ $libro->title }}
                    </h1>

                    <!-- Autores -->
                    <div class="mb-6">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Autoría</span>
                        <div class="flex flex-wrap gap-2 text-sm text-slate-800 font-semibold">
                            @forelse($libro->authors as $autor)
                                <a href="{{ route('catalogo.buscar', ['autor' => $autor->id]) }}" class="text-blue-600 hover:underline">
                                    {{ $autor->full_name }}
                                </a>
                                @if(!$loop->last) <span class="text-slate-400">&bull;</span> @endif
                            @empty
                                <span class="text-slate-600">Autoría Institucional</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- Sinopsis -->
                    <div class="mb-8">
                        <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Sinopsis / Resumen</h2>
                        <div class="prose prose-sm text-slate-600 leading-relaxed text-justify">
                            {{ $libro->synopsis ?: 'Esta publicación no cuenta con una sinopsis descriptiva registrada en el repositorio.' }}
                        </div>
                    </div>

                    <!-- FICHA TÉCNICA ESTRUCTURADA -->
                    <div class="border-t border-slate-200 pt-6">
                        <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-4">Ficha Técnica de Publicación</h2>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                            @if($libro->publisher)
                                <div>
                                    <dt class="text-slate-400 font-medium">Editorial:</dt>
                                    <dd class="text-slate-900 font-semibold mt-0.5">{{ $libro->publisher->name }}</dd>
                                </div>
                            @endif

                            @if($libro->publication_year)
                                <div>
                                    <dt class="text-slate-400 font-medium">Año de Publicación:</dt>
                                    <dd class="text-slate-900 font-semibold mt-0.5">{{ $libro->publication_year }}</dd>
                                </div>
                            @endif

                            @if($libro->language)
                                <div>
                                    <dt class="text-slate-400 font-medium">Idioma:</dt>
                                    <dd class="text-slate-900 font-semibold mt-0.5">{{ $libro->language->name }}</dd>
                                </div>
                            @endif

                            @if($libro->isbn)
                                <div>
                                    <dt class="text-slate-400 font-medium">ISBN / Depósito Legal:</dt>
                                    <dd class="text-slate-900 font-semibold mt-0.5">{{ $libro->isbn }}</dd>
                                </div>
                            @endif

                            @if($libro->page_count)
                                <div>
                                    <dt class="text-slate-400 font-medium">Número de Páginas:</dt>
                                    <dd class="text-slate-900 font-semibold mt-0.5">{{ $libro->page_count }} págs.</dd>
                                </div>
                            @endif

                            @if($libro->published_at)
                                <div>
                                    <dt class="text-slate-400 font-medium">Fecha de Ingreso al Repositorio:</dt>
                                    <dd class="text-slate-900 font-semibold mt-0.5">{{ $libro->published_at->format('d/m/Y') }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Palabras Clave -->
                    @if($libro->keywords && count($libro->keywords) > 0)
                        <div class="mt-6 pt-4 border-t border-slate-100">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-2">Palabras Clave:</span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($libro->keywords as $kw)
                                    <a href="{{ route('catalogo.buscar', ['q' => $kw->name]) }}"
                                        class="px-2.5 py-1 rounded-lg text-xs bg-slate-100 hover:bg-blue-50 hover:text-blue-600 text-slate-600 transition">
                                        #{{ $kw->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- PUBLICACIONES RELACIONADAS -->
    @if(!empty($relacionados) && count($relacionados) > 0)
        <div class="mt-12">
            <h2 class="text-xl font-bold text-slate-900 mb-6">Publicaciones Relacionadas</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($relacionados as $rel)
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm hover:shadow-md transition flex space-x-4">
                        <div class="w-16 h-24 bg-slate-100 rounded-xl overflow-hidden flex-shrink-0">
                            @if(!empty($rel->cover_path))
                                <img src="{{ Storage::url($rel->cover_path) }}" alt="{{ $rel->title }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex flex-col justify-between flex-1">
                            <h3 class="text-xs font-bold text-slate-900 line-clamp-2">
                                <a href="{{ route('libros.show', $rel->slug) }}" class="hover:text-blue-600">{{ $rel->title }}</a>
                            </h3>
                            <a href="{{ route('libros.show', $rel->slug) }}" class="text-xs text-blue-600 font-bold hover:underline">
                                Ver Ficha &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
