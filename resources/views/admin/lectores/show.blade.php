@extends('layouts.admin')

@section('title', 'Perfil de Lector: ' . $lector->full_name)
@section('page_title', 'Detalle de Lector')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.lectores.index') }}" class="text-xs text-slate-500 hover:text-slate-800 font-semibold flex items-center">
            &larr; Volver a la lista de lectores
        </a>
    </div>

    <!-- TARJETA INFORMACIÓN LECTOR -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xl">
                    {{ strtoupper(substr($lector->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $lector->full_name }}</h2>
                    <p class="text-xs text-slate-500">{{ $lector->email }}</p>
                    <div class="mt-2 flex items-center space-x-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $lector->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                            {{ $lector->is_active ? 'ACTIVO' : 'SUSPENDIDO' }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $lector->hasVerifiedEmail() ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $lector->hasVerifiedEmail() ? 'Correo Verificado' : 'Verificación Pendiente' }}
                        </span>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.lectores.estado', $lector->id) }}" method="POST">
                @csrf
                <input type="hidden" name="activo" value="{{ $lector->is_active ? '0' : '1' }}">
                <button type="submit" class="px-4 py-2 text-xs font-bold rounded-xl transition shadow-sm {{ $lector->is_active ? 'bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                    {{ $lector->is_active ? 'Suspender Acceso' : 'Reactivar Acceso' }}
                </button>
            </form>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-8 pt-6 border-t border-slate-100 text-xs">
            <div>
                <span class="text-slate-400 block font-medium">Fecha de Registro:</span>
                <strong class="text-slate-800 mt-1 block">{{ $lector->created_at->format('d/m/Y H:i') }}</strong>
            </div>
            <div>
                <span class="text-slate-400 block font-medium">Último Acceso:</span>
                <strong class="text-slate-800 mt-1 block">{{ $lector->last_login_at ? $lector->last_login_at->format('d/m/Y H:i') : 'Sin registros' }}</strong>
            </div>
            <div>
                <span class="text-slate-400 block font-medium">Última Dirección IP:</span>
                <strong class="text-slate-800 mt-1 block">{{ $lector->last_login_ip ?: 'No registrada' }}</strong>
            </div>
            <div>
                <span class="text-slate-400 block font-medium">Total Descargas:</span>
                <strong class="text-slate-800 mt-1 block">{{ $lector->downloadLogs->count() }} documentos</strong>
            </div>
        </div>
    </div>

    <!-- HISTORIAL DE DESCARGAS DEL LECTOR -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm">
        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">Historial de Descargas Autorizadas</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                        <th class="p-3">Tipo</th>
                        <th class="p-3">ID Recurso</th>
                        <th class="p-3">Dirección IP</th>
                        <th class="p-3">Navegador / Dispositivo</th>
                        <th class="p-3">Fecha y Hora</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($lector->downloadLogs as $log)
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 font-bold text-blue-600">{{ $log->downloadable_type }}</td>
                            <td class="p-3">#{{ $log->downloadable_id }}</td>
                            <td class="p-3 font-mono text-slate-600">{{ $log->ip_address }}</td>
                            <td class="p-3 max-w-xs truncate text-slate-500">{{ $log->user_agent }}</td>
                            <td class="p-3 whitespace-nowrap text-slate-500">{{ $log->downloaded_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-400">El lector aún no ha realizado descargas de documentos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
