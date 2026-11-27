@extends('layouts.admin')

@section('title', 'Guías Institucionales')
@section('page_title', 'Administración de Guías y Manuales')

@section('content')
<div class="space-y-6" x-data="{ modalOpen: false, editMode: false, guiaId: null, gTitle: '', gDesc: '', gCat: '', gOrder: 0, gStatus: 'ACTIVO' }">
    <!-- BARRA SUPERIOR -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-800">Guías y Documentos de Apoyo</h3>
            <p class="text-xs text-slate-500">Documentación normativa, manuales de usuario y guías técnicas.</p>
        </div>
        <button @click="editMode = false; guiaId = null; gTitle = ''; gDesc = ''; gCat = ''; gOrder = 0; gStatus = 'ACTIVO'; modalOpen = true"
            class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow-md shadow-purple-600/20 transition flex items-center">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nueva Guía
        </button>
    </div>

    <!-- TABLA DE GUÍAS -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                    <th class="p-4">Orden</th>
                    <th class="p-4">Título y Descripción</th>
                    <th class="p-4">Categoría</th>
                    <th class="p-4">Archivo / Tamaño</th>
                    <th class="p-4">Descargas</th>
                    <th class="p-4">Estado</th>
                    <th class="p-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($guias as $guia)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-bold text-slate-400">{{ $guia['display_order'] }}</td>
                        <td class="p-4 max-w-sm">
                            <span class="font-bold text-slate-900 block">{{ $guia['title'] }}</span>
                            <span class="text-[10px] text-slate-400 line-clamp-1">{{ $guia['description'] }}</span>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700">
                                {{ $guia['category']['name'] ?? 'General' }}
                            </span>
                        </td>
                        <td class="p-4 text-slate-500">
                            <div>{{ $guia['file_name'] }}</div>
                            <div class="text-[10px] text-slate-400">{{ number_format(($guia['file_size_bytes'] ?? 0) / 1024 / 1024, 2) }} MB</div>
                        </td>
                        <td class="p-4 font-bold text-slate-700">
                            {{ $guia['downloads_count'] }} descargas
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $guia['status'] === 'ACTIVO' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $guia['status'] }}
                            </span>
                        </td>
                        <td class="p-4 text-right space-x-1 whitespace-nowrap">
                            <a href="{{ route('guias.descargar', $guia['id']) }}" class="p-1.5 text-purple-600 hover:bg-purple-50 rounded-lg inline-block" title="Descargar PDF">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                            </a>

                            <button @click="editMode = true; guiaId = {{ $guia['id'] }}; gTitle = '{{ addslashes($guia['title']) }}'; gDesc = '{{ addslashes($guia['description'] ?? '') }}'; gCat = '{{ $guia['category_id'] ?? '' }}'; gOrder = {{ $guia['display_order'] }}; gStatus = '{{ $guia['status'] }}'; modalOpen = true"
                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg inline-block" title="Editar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>

                            <form action="{{ route('admin.guias.destroy', $guia['id']) }}" method="POST" class="inline" onsubmit="return confirm('¿Desea eliminar esta guía?')">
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
                        <td colspan="7" class="p-8 text-center text-slate-400">No hay guías institucionales registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODAL CREAR / EDITAR GUÍA -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div @click.away="modalOpen = false" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 max-w-md w-full shadow-2xl">
            <h3 class="text-base font-bold text-slate-900 mb-4" x-text="editMode ? 'Modificar Guía' : 'Nueva Guía Institucional'"></h3>

            <form :action="editMode ? '{{ url('admin/guias') }}/' + guiaId : '{{ route('admin.guias.store') }}'" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Título</label>
                    <input type="text" name="title" x-model="gTitle" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Categoría</label>
                    <select name="category_id" x-model="gCat" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800">
                        <option value="">Sin Categoría</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat['id'] }}">{{ $cat['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Descripción</label>
                    <textarea name="description" x-model="gDesc" rows="2"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Orden</label>
                        <input type="number" name="display_order" x-model="gOrder" min="0"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Estado</label>
                        <select name="status" x-model="gStatus" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800">
                            <option value="ACTIVO">ACTIVO</option>
                            <option value="INACTIVO">INACTIVO</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Archivo PDF</label>
                    <input type="file" name="file" accept="application/pdf" :required="!editMode"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:bg-purple-100 file:text-purple-700">
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 text-xs font-semibold rounded-xl text-slate-600 hover:bg-slate-100">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold rounded-xl bg-purple-600 hover:bg-purple-700 text-white shadow-md">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
