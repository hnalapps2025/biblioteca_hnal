@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Tablero de Control y Estadísticas')

@section('content')
<div class="space-y-8">
    <!-- TARJETAS DE INDICADORES (KPIS) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Libros -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Publicaciones</p>
                    <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $metricas['total_libros'] ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-slate-500 space-x-2">
                <span class="text-emerald-600 font-semibold">{{ $metricas['libros_activos'] ?? 0 }} activas</span>
                <span>&bull;</span>
                <span class="text-amber-600 font-semibold">{{ $metricas['libros_retirados'] ?? 0 }} retiradas</span>
            </div>
        </div>

        <!-- Total Lectores -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Lectores Registrados</p>
                    <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $metricas['total_lectores'] ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-slate-500">
                <span class="text-emerald-600 font-semibold">{{ $metricas['lectores_activos'] ?? 0 }} con cuenta activa</span>
            </div>
        </div>

        <!-- Total Descargas -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Descargas Autorizadas</p>
                    <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $metricas['total_descargas'] ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-slate-500">
                <span>Registro auditado en SQL Server</span>
            </div>
        </div>

        <!-- Total Categorías y Autores -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Categorías y Autores</p>
                    <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $metricas['total_categorias'] ?? 0 }} / {{ $metricas['total_autores'] ?? 0 }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-slate-500">
                <span>Estructura temática normalizada</span>
            </div>
        </div>
    </div>

    <!-- TABLAS DE RESUMEN Y RANKING -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Libros Más Consultados -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Publicaciones Más Consultadas</h3>
                <span class="text-xs text-slate-400">Top 5</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($metricas['mas_consultados'] ?? [] as $libro)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="truncate pr-4 flex-1">
                            <a href="{{ route('admin.libros.edit', $libro->id) }}" class="font-bold text-slate-800 hover:text-blue-600 truncate block">
                                {{ $libro->title }}
                            </a>
                            <span class="text-slate-400">{{ $libro->authors_text ?: 'Autor institucional' }}</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-bold whitespace-nowrap">
                            {{ $libro->views_count }} vistas
                        </span>
                    </div>
                @empty
                    <p class="py-4 text-xs text-slate-400 text-center">No hay registros de consultas aún.</p>
                @endforelse
            </div>
        </div>

        <!-- Libros Más Descargados -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Publicaciones Más Descargadas</h3>
                <span class="text-xs text-slate-400">Top 5</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($metricas['mas_descargados'] ?? [] as $libro)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="truncate pr-4 flex-1">
                            <a href="{{ route('admin.libros.edit', $libro->id) }}" class="font-bold text-slate-800 hover:text-blue-600 truncate block">
                                {{ $libro->title }}
                            </a>
                            <span class="text-slate-400">{{ $libro->authors_text ?: 'Autor institucional' }}</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-purple-50 text-purple-700 font-bold whitespace-nowrap">
                            {{ $libro->downloads_count }} descargas
                        </span>
                    </div>
                @empty
                    <p class="py-4 text-xs text-slate-400 text-center">No hay registros de descargas aún.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ÚLTIMOS LIBROS Y ÚLTIMOS LECTORES -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Últimos Libros Registrados -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Últimos Libros Ingresados</h3>
                <a href="{{ route('admin.libros.create') }}" class="text-xs text-blue-600 font-bold hover:underline">+ Nuevo Libro</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($metricas['ultimos_libros'] ?? [] as $libro)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="truncate pr-4 flex-1">
                            <span class="font-bold text-slate-800 block truncate">{{ $libro->title }}</span>
                            <span class="text-slate-400">{{ $libro->categories_text ?: 'Sin categoría' }}</span>
                        </div>
                        <span class="text-slate-400 whitespace-nowrap">{{ $libro->created_at->format('d/m/Y') }}</span>
                    </div>
                @empty
                    <p class="py-4 text-xs text-slate-400 text-center">No hay libros registrados.</p>
                @endforelse
            </div>
        </div>

        <!-- Últimos Lectores Registrados -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Últimos Lectores Registrados</h3>
                <a href="{{ route('admin.lectores.index') }}" class="text-xs text-blue-600 font-bold hover:underline">Ver Todos</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($metricas['ultimos_lectores'] ?? [] as $lector)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="truncate pr-4 flex-1">
                            <span class="font-bold text-slate-800 block truncate">{{ $lector->full_name }}</span>
                            <span class="text-slate-400">{{ $lector->email }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $lector->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                            {{ $lector->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                @empty
                    <p class="py-4 text-xs text-slate-400 text-center">No hay lectores registrados.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
