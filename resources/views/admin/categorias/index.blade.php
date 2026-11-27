@extends('layouts.admin')

@section('title', 'Categorías')
@section('page_title', 'Administración de Categorías Temáticas')

@section('content')
<div class="space-y-6" x-data="{ modalOpen: false, editMode: false, catId: null, catName: '', catDesc: '', catOrder: 0, catActive: 1 }">
    <!-- BARRA SUPERIOR -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-800">Catálogo de Categorías</h3>
            <p class="text-xs text-slate-500">Organización temático-estructural de publicaciones.</p>
        </div>
        <button @click="editMode = false; catId = null; catName = ''; catDesc = ''; catOrder = 0; catActive = 1; modalOpen = true"
            class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow-md shadow-purple-600/20 transition flex items-center">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nueva Categoría
        </button>
    </div>

    <!-- TABLA DE CATEGORÍAS -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                    <th class="p-4">Orden</th>
                    <th class="p-4">Nombre / Slug</th>
                    <th class="p-4">Descripción</th>
                    <th class="p-4">Libros Asociados</th>
                    <th class="p-4">Estado</th>
                    <th class="p-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($categorias as $cat)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-bold text-slate-400">{{ $cat['display_order'] }}</td>
                        <td class="p-4">
                            <span class="font-bold text-slate-900 block">{{ $cat['name'] }}</span>
                            <span class="text-[10px] text-slate-400">/{{ $cat['slug'] }}</span>
                        </td>
                        <td class="p-4 max-w-sm truncate text-slate-500">
                            {{ $cat['description'] ?: 'Sin descripción' }}
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700">
                                {{ $cat['books_count'] ?? 0 }} publicaciones
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $cat['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $cat['is_active'] ? 'ACTIVA' : 'INACTIVA' }}
                            </span>
                        </td>
                        <td class="p-4 text-right space-x-1 whitespace-nowrap">
                            <button @click="editMode = true; catId = {{ $cat['id'] }}; catName = '{{ addslashes($cat['name']) }}'; catDesc = '{{ addslashes($cat['description'] ?? '') }}'; catOrder = {{ $cat['display_order'] }}; catActive = {{ $cat['is_active'] ? 1 : 0 }}; modalOpen = true"
                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg inline-block" title="Editar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>

                            <form action="{{ route('admin.categorias.destroy', $cat['id']) }}" method="POST" class="inline" onsubmit="return confirm('¿Desea eliminar esta categoría?')">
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
                        <td colspan="6" class="p-8 text-center text-slate-400">No hay categorías registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODAL CREAR / EDITAR CATEGORÍA -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div @click.away="modalOpen = false" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 max-w-md w-full shadow-2xl">
            <h3 class="text-base font-bold text-slate-900 mb-4" x-text="editMode ? 'Modificar Categoría' : 'Nueva Categoría'"></h3>

            <form :action="editMode ? '{{ url('admin/categorias') }}/' + catId : '{{ route('admin.categorias.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nombre</label>
                    <input type="text" name="name" x-model="catName" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Descripción</label>
                    <textarea name="description" x-model="catDesc" rows="3"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Orden</label>
                        <input type="number" name="display_order" x-model="catOrder" min="0"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">
                    </div>

                    <div class="flex items-center pt-5">
                        <label class="flex items-center space-x-2 text-xs text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" :checked="catActive == 1"
                                class="rounded text-purple-600 focus:ring-purple-500">
                            <span class="font-bold">Activa</span>
                        </label>
                    </div>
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
