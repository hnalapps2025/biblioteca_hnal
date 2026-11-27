@extends('layouts.admin')

@section('title', 'Gestión de Libros')
@section('page_title', 'Administración de Publicaciones Digitales')

@section('content')
<div class="space-y-6">
    <!-- BARRA SUPERIOR: BÚSQUEDA Y NUEVO LIBRO -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.libros.index') }}" method="GET" class="flex flex-wrap items-center gap-2 flex-1 w-full sm:w-auto">
            <input type="text" name="q" value="{{ $filtros['q'] ?? '' }}" placeholder="Buscar por título o ISBN..."
                class="bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-900 focus:border-purple-500 w-full sm:w-64">

            <select name="estado" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700">
                <option value="">Todos los Estados</option>
                <option value="ACTIVO" {{ ($filtros['estado'] ?? '') === 'ACTIVO' ? 'selected' : '' }}>ACTIVO</option>
                <option value="RETIRADO" {{ ($filtros['estado'] ?? '') === 'RETIRADO' ? 'selected' : '' }}>RETIRADO</option>
                <option value="BORRADOR" {{ ($filtros['estado'] ?? '') === 'BORRADOR' ? 'selected' : '' }}>BORRADOR</option>
            </select>

            <select name="categoria" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700">
                <option value="">Todas las Categorías</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat['id'] }}" {{ ($filtros['categoria'] ?? '') == $cat['id'] ? 'selected' : '' }}>
                        {{ $cat['name'] }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-semibold px-4 py-2 rounded-xl text-xs transition">
                Filtrar
            </button>
        </form>

        <a href="{{ route('admin.libros.create') }}" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow-md shadow-purple-600/20 transition flex items-center whitespace-nowrap">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nuevo Libro
        </a>
    </div>

    <!-- TABLA DE LIBROS -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                        <th class="p-4">Publicación</th>
                        <th class="p-4">Autor(es)</th>
                        <th class="p-4">Categoría(s)</th>
                        <th class="p-4">Año / ISBN</th>
                        <th class="p-4">Métricas</th>
                        <th class="p-4">Estado</th>
                        <th class="p-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($libros as $libro)
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Portada y Título -->
                            <td class="p-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-14 bg-slate-100 rounded-lg overflow-hidden flex-shrink-0 border border-slate-200">
                                        @if($libro->cover_path)
                                            <img src="{{ Storage::url($libro->cover_path) }}" alt="{{ $libro->title }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="max-w-xs">
                                        <a href="{{ route('libros.show', $libro->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-blue-600 line-clamp-2">
                                            {{ $libro->title }}
                                        </a>
                                        <span class="text-[10px] text-slate-400 font-medium">{{ $libro->document_type }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Autores -->
                            <td class="p-4 max-w-xs truncate">
                                {{ $libro->authors_text ?: 'Sin autor' }}
                            </td>

                            <!-- Categorías -->
                            <td class="p-4 max-w-xs truncate">
                                {{ $libro->categories_text ?: 'Sin categoría' }}
                            </td>

                            <!-- Año / ISBN -->
                            <td class="p-4 whitespace-nowrap">
                                <div>{{ $libro->publication_year ?? 'S/A' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $libro->isbn ?? 'Sin ISBN' }}</div>
                            </td>

                            <!-- Métricas -->
                            <td class="p-4 whitespace-nowrap">
                                <div class="text-slate-600"><strong>{{ $libro->views_count }}</strong> vistas</div>
                                <div class="text-slate-400"><strong>{{ $libro->downloads_count }}</strong> descargas</div>
                            </td>

                            <!-- Estado -->
                            <td class="p-4 whitespace-nowrap">
                                @if($libro->status === 'ACTIVO')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        ACTIVO
                                    </span>
                                @elseif($libro->status === 'RETIRADO')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                        RETIRADO
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800">
                                        BORRADOR
                                    </span>
                                @endif
                            </td>

                            <!-- Acciones -->
                            <td class="p-4 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('admin.libros.edit', $libro->id) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg inline-block" title="Editar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>

                                @if($libro->status === 'ACTIVO')
                                    <form action="{{ route('admin.libros.retirar', $libro->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Desea retirar esta publicación del catálogo público?')">
                                        @csrf
                                        <button type="submit" class="p-1.5 text-amber-600 hover:bg-amber-50 rounded-lg inline-block" title="Retirar publicación">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                                            </svg>
                                        </button>
                                    </form>
                                @elseif($libro->status === 'RETIRADO')
                                    <form action="{{ route('admin.libros.reactivar', $libro->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg inline-block" title="Reactivar publicación">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.libros.destroy', $libro->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Está seguro de eliminar esta publicación del sistema?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg inline-block" title="Eliminar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-400">
                                No se encontraron publicaciones con los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($libros->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $libros->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
