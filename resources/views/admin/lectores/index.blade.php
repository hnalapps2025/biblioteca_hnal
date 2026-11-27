@extends('layouts.admin')

@section('title', 'Lectores')
@section('page_title', 'Administración de Lectores Registrados')

@section('content')
<div class="space-y-6">
    <!-- FILTROS -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.lectores.index') }}" method="GET" class="flex flex-wrap items-center gap-2 flex-1 w-full sm:w-auto">
            <input type="text" name="q" value="{{ $filtros['q'] ?? '' }}" placeholder="Buscar por nombre o correo..."
                class="bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-900 focus:border-purple-500 w-full sm:w-64">

            <select name="estado" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700">
                <option value="">Todos los Estados</option>
                <option value="1" {{ ($filtros['estado'] ?? '') === '1' ? 'selected' : '' }}>Activos</option>
                <option value="0" {{ ($filtros['estado'] ?? '') === '0' ? 'selected' : '' }}>Suspendidos</option>
            </select>

            <select name="verificado" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700">
                <option value="">Verificación de Correo</option>
                <option value="1" {{ ($filtros['verificado'] ?? '') === '1' ? 'selected' : '' }}>Verificados</option>
                <option value="0" {{ ($filtros['verificado'] ?? '') === '0' ? 'selected' : '' }}>Pendientes</option>
            </select>

            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-semibold px-4 py-2 rounded-xl text-xs transition">
                Filtrar
            </button>
        </form>
    </div>

    <!-- TABLA DE LECTORES -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                    <th class="p-4">Lector</th>
                    <th class="p-4">Correo Institucional</th>
                    <th class="p-4">Registro / Último Acceso</th>
                    <th class="p-4">Correo Verificado</th>
                    <th class="p-4">Estado Cuenta</th>
                    <th class="p-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($lectores as $lector)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr($lector->name, 0, 1)) }}
                                </div>
                                <span class="font-bold text-slate-900">{{ $lector->full_name }}</span>
                            </div>
                        </td>
                        <td class="p-4 text-slate-600">
                            {{ $lector->email }}
                        </td>
                        <td class="p-4 whitespace-nowrap text-slate-500">
                            <div>Registrado: {{ $lector->created_at->format('d/m/Y') }}</div>
                            <div class="text-[10px] text-slate-400">Acceso: {{ $lector->last_login_at ? $lector->last_login_at->format('d/m/Y H:i') : 'Nunca' }}</div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if($lector->hasVerifiedEmail())
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    Verificado
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                    Pendiente
                                </span>
                            @endif
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $lector->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $lector->is_active ? 'ACTIVO' : 'SUSPENDIDO' }}
                            </span>
                        </td>
                        <td class="p-4 text-right space-x-1 whitespace-nowrap">
                            <a href="{{ route('admin.lectores.show', $lector->id) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg inline-block" title="Ver Historial">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>

                            <form action="{{ route('admin.lectores.estado', $lector->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Confirma cambiar el estado de este lector?')">
                                @csrf
                                <input type="hidden" name="activo" value="{{ $lector->is_active ? '0' : '1' }}">
                                <button type="submit" class="p-1.5 {{ $lector->is_active ? 'text-amber-600 hover:bg-amber-50' : 'text-emerald-600 hover:bg-emerald-50' }} rounded-lg inline-block"
                                    title="{{ $lector->is_active ? 'Suspender Lector' : 'Activar Lector' }}">
                                    @if($lector->is_active)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    @endif
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400">No se encontraron lectores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($lectores && $lectores->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $lectores->appends($filtros)->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
