@extends('layouts.admin')

@section('title', 'Registro de Auditoría')
@section('page_title', 'Trazabilidad y Registro de Auditoría')

@section('content')
<div class="space-y-6" x-data="{ payloadModal: false, payloadTitle: '', payloadContent: '' }">
    <!-- FILTROS DE AUDITORÍA -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <form action="{{ route('admin.auditoria.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="text" name="usuario" value="{{ $filtros['usuario'] ?? '' }}" placeholder="Buscar por usuario o correo..."
                class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">

            <select name="accion" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:border-purple-500">
                <option value="">Todas las Acciones</option>
                <option value="LOGIN" {{ ($filtros['accion'] ?? '') === 'LOGIN' ? 'selected' : '' }}>LOGIN</option>
                <option value="LOGOUT" {{ ($filtros['accion'] ?? '') === 'LOGOUT' ? 'selected' : '' }}>LOGOUT</option>
                <option value="LOGIN_FAILED" {{ ($filtros['accion'] ?? '') === 'LOGIN_FAILED' ? 'selected' : '' }}>LOGIN_FAILED</option>
                <option value="BOOK_CREATE" {{ ($filtros['accion'] ?? '') === 'BOOK_CREATE' ? 'selected' : '' }}>BOOK_CREATE</option>
                <option value="BOOK_UPDATE" {{ ($filtros['accion'] ?? '') === 'BOOK_UPDATE' ? 'selected' : '' }}>BOOK_UPDATE</option>
                <option value="BOOK_RETIRE" {{ ($filtros['accion'] ?? '') === 'BOOK_RETIRE' ? 'selected' : '' }}>BOOK_RETIRE</option>
                <option value="DOWNLOAD_BOOK" {{ ($filtros['accion'] ?? '') === 'DOWNLOAD_BOOK' ? 'selected' : '' }}>DOWNLOAD_BOOK</option>
                <option value="DOWNLOAD_GUIDE" {{ ($filtros['accion'] ?? '') === 'DOWNLOAD_GUIDE' ? 'selected' : '' }}>DOWNLOAD_GUIDE</option>
                <option value="CATEGORY_CREATE" {{ ($filtros['accion'] ?? '') === 'CATEGORY_CREATE' ? 'selected' : '' }}>CATEGORY_CREATE</option>
                <option value="USER_ACTIVATE" {{ ($filtros['accion'] ?? '') === 'USER_ACTIVATE' ? 'selected' : '' }}>USER_ACTIVATE</option>
                <option value="USER_SUSPEND" {{ ($filtros['accion'] ?? '') === 'USER_SUSPEND' ? 'selected' : '' }}>USER_SUSPEND</option>
            </select>

            <input type="date" name="fecha_desde" value="{{ $filtros['fecha_desde'] ?? '' }}"
                class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900" title="Fecha Desde">

            <input type="date" name="fecha_hasta" value="{{ $filtros['fecha_hasta'] ?? '' }}"
                class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900" title="Fecha Hasta">

            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 rounded-xl text-xs transition shadow-sm">
                Filtrar Auditoría
            </button>
        </form>
    </div>

    <!-- TABLA DE LOGS -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                        <th class="p-3">Fecha y Hora</th>
                        <th class="p-3">Acción</th>
                        <th class="p-3">Usuario Responsable</th>
                        <th class="p-3">Descripción de la Operación</th>
                        <th class="p-3">IP / Origen</th>
                        <th class="p-3 text-right">Detalle</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-3 whitespace-nowrap font-mono text-slate-500">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ str_contains($log->action, 'FAIL') || str_contains($log->action, 'BLOCK') ? 'bg-red-100 text-red-800' : (str_contains($log->action, 'DOWNLOAD') ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                @if($log->user)
                                    <span class="font-bold text-slate-900 block">{{ $log->user->full_name }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $log->user->email }}</span>
                                @else
                                    <span class="text-slate-400 italic">Sistema / Anónimo</span>
                                @endif
                            </td>
                            <td class="p-3 max-w-md text-slate-800">
                                {{ $log->description }}
                            </td>
                            <td class="p-3 whitespace-nowrap font-mono text-slate-500">
                                {{ $log->ip_address ?: '-' }}
                            </td>
                            <td class="p-3 text-right whitespace-nowrap">
                                @if($log->payload_before || $log->payload_after)
                                    <button @click="payloadTitle = '{{ $log->action }} #{{ $log->id }}'; payloadContent = JSON.stringify({ antes: {!! $log->payload_before ?: 'null' !!}, despues: {!! $log->payload_after ?: 'null' !!} }, null, 2); payloadModal = true"
                                        class="px-2 py-1 text-[11px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg transition">
                                        Payload
                                    </button>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">No se encontraron registros de auditoría.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs && $logs->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $logs->appends($filtros)->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL DE PAYLOAD AUDITORÍA -->
    <div x-show="payloadModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div @click.away="payloadModal = false" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 max-w-xl w-full shadow-2xl">
            <h3 class="text-base font-bold text-slate-900 mb-2" x-text="'Detalle de Cambios: ' + payloadTitle"></h3>
            <pre class="bg-slate-900 text-emerald-400 p-4 rounded-2xl text-xs overflow-auto max-h-96 font-mono leading-relaxed" x-text="payloadContent"></pre>
            <div class="pt-4 flex justify-end">
                <button type="button" @click="payloadModal = false" class="px-4 py-2 text-xs font-semibold rounded-xl bg-slate-200 text-slate-800 hover:bg-slate-300">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
