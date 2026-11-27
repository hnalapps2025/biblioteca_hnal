@extends('layouts.admin')

@section('title', 'Banners')
@section('page_title', 'Administración de Banners Institucionales')

@section('content')
<div class="space-y-6" x-data="{ modalOpen: false, editMode: false, bannerId: null, bTitle: '', bDesc: '', bBtnText: '', bBtnUrl: '', bOrder: 0, bLoc: 'HOME_PRINCIPAL', bStart: '', bEnd: '', bActive: 1 }">
    <!-- BARRA SUPERIOR -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-800">Banners y Promociones Destacadas</h3>
            <p class="text-xs text-slate-500">Configuración de avisos y novedades en la portada del catálogo.</p>
        </div>
        <button @click="editMode = false; bannerId = null; bTitle = ''; bDesc = ''; bBtnText = ''; bBtnUrl = ''; bOrder = 0; bLoc = 'HOME_PRINCIPAL'; bStart = ''; bEnd = ''; bActive = 1; modalOpen = true"
            class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow-md shadow-purple-600/20 transition flex items-center">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nuevo Banner
        </button>
    </div>

    <!-- TABLA DE BANNERS -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                    <th class="p-4">Imagen</th>
                    <th class="p-4">Título y Descripción</th>
                    <th class="p-4">Ubicación / Orden</th>
                    <th class="p-4">Vigencia Fechas</th>
                    <th class="p-4">Estado</th>
                    <th class="p-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($banners as $b)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4">
                            <div class="w-20 h-12 bg-slate-100 rounded-lg overflow-hidden border border-slate-200">
                                @if(!empty($b['image_path']))
                                    <img src="{{ Storage::url($b['image_path']) }}" alt="{{ $b['title'] }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                        </td>
                        <td class="p-4 max-w-xs">
                            <span class="font-bold text-slate-900 block truncate">{{ $b['title'] }}</span>
                            <span class="text-[10px] text-slate-400 line-clamp-1">{{ $b['description'] }}</span>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                {{ $b['location'] }}
                            </span>
                            <div class="text-[10px] text-slate-400 mt-1">Orden: {{ $b['display_order'] }}</div>
                        </td>
                        <td class="p-4 whitespace-nowrap text-slate-500">
                            <div>Desde: {{ $b['start_date'] ? \Carbon\Carbon::parse($b['start_date'])->format('d/m/Y') : 'Permanente' }}</div>
                            <div>Hasta: {{ $b['end_date'] ? \Carbon\Carbon::parse($b['end_date'])->format('d/m/Y') : 'Indefinido' }}</div>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $b['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $b['is_active'] ? 'ACTIVO' : 'INACTIVO' }}
                            </span>
                        </td>
                        <td class="p-4 text-right space-x-1 whitespace-nowrap">
                            <button @click="editMode = true; bannerId = {{ $b['id'] }}; bTitle = '{{ addslashes($b['title']) }}'; bDesc = '{{ addslashes($b['description'] ?? '') }}'; bBtnText = '{{ addslashes($b['button_text'] ?? '') }}'; bBtnUrl = '{{ addslashes($b['button_url'] ?? '') }}'; bOrder = {{ $b['display_order'] }}; bLoc = '{{ $b['location'] }}'; bStart = '{{ $b['start_date'] ? \Carbon\Carbon::parse($b['start_date'])->format('Y-m-d') : '' }}'; bEnd = '{{ $b['end_date'] ? \Carbon\Carbon::parse($b['end_date'])->format('Y-m-d') : '' }}'; bActive = {{ $b['is_active'] ? 1 : 0 }}; modalOpen = true"
                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg inline-block" title="Editar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>

                            <form action="{{ route('admin.banners.destroy', $b['id']) }}" method="POST" class="inline" onsubmit="return confirm('¿Desea eliminar este banner?')">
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
                        <td colspan="6" class="p-8 text-center text-slate-400">No hay banners configurados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODAL CREAR / EDITAR BANNER -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div @click.away="modalOpen = false" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 max-w-lg w-full shadow-2xl">
            <h3 class="text-base font-bold text-slate-900 mb-4" x-text="editMode ? 'Modificar Banner' : 'Nuevo Banner'"></h3>

            <form :action="editMode ? '{{ url('admin/banners') }}/' + bannerId : '{{ route('admin.banners.store') }}'" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Título</label>
                    <input type="text" name="title" x-model="bTitle" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Descripción</label>
                    <textarea name="description" x-model="bDesc" rows="2"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Texto Botón</label>
                        <input type="text" name="button_text" x-model="bBtnText" placeholder="Ej. Ver Libro"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Enlace Botón</label>
                        <input type="text" name="button_url" x-model="bBtnUrl" placeholder="/catalogo?..."
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ubicación</label>
                        <select name="location" x-model="bLoc" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800">
                            <option value="HOME_PRINCIPAL">Portada Principal</option>
                            <option value="CATALOGO_HEADER">Encabezado Catálogo</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Orden</label>
                        <input type="number" name="display_order" x-model="bOrder" min="0"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Fecha Inicio</label>
                        <input type="date" name="start_date" x-model="bStart"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Fecha Fin</label>
                        <input type="date" name="end_date" x-model="bEnd"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Imagen del Banner</label>
                    <input type="file" name="image" accept="image/*" :required="!editMode"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:bg-purple-100 file:text-purple-700">
                </div>

                <div class="flex items-center">
                    <label class="flex items-center space-x-2 text-xs text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" :checked="bActive == 1"
                            class="rounded text-purple-600 focus:ring-purple-500">
                        <span class="font-bold">Banner Activo</span>
                    </label>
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
