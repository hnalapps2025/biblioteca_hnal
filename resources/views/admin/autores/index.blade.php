@extends('layouts.admin')

@section('title', 'Autores')
@section('page_title', 'Administración de Autores e Investigadores')

@section('content')
<div class="space-y-6" x-data="{ modalOpen: false, editMode: false, authorId: null, fName: '', lName: '', bio: '', nat: '', act: 1 }">
    <!-- BARRA SUPERIOR -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-800">Directorio de Autores</h3>
            <p class="text-xs text-slate-500">Gestión de investigadores y autores vinculados a las publicaciones.</p>
        </div>
        <button @click="editMode = false; authorId = null; fName = ''; lName = ''; bio = ''; nat = ''; act = 1; modalOpen = true"
            class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow-md shadow-purple-600/20 transition flex items-center">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nuevo Autor
        </button>
    </div>

    <!-- TABLA DE AUTORES -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                    <th class="p-4">Autor / Investigador</th>
                    <th class="p-4">Nacionalidad</th>
                    <th class="p-4">Biografía</th>
                    <th class="p-4">Libros Vinculados</th>
                    <th class="p-4">Estado</th>
                    <th class="p-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($autores as $autor)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4">
                            <span class="font-bold text-slate-900 block">{{ $autor['last_name'] }}, {{ $autor['first_name'] }}</span>
                        </td>
                        <td class="p-4 text-slate-500">
                            {{ $autor['nationality'] ?: 'No especificada' }}
                        </td>
                        <td class="p-4 max-w-sm truncate text-slate-500">
                            {{ $autor['biography'] ?: 'Sin biografía' }}
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700">
                                {{ $autor['books_count'] ?? 0 }} libros
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $autor['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $autor['is_active'] ? 'ACTIVO' : 'INACTIVO' }}
                            </span>
                        </td>
                        <td class="p-4 text-right space-x-1 whitespace-nowrap">
                            <button @click="editMode = true; authorId = {{ $autor['id'] }}; fName = '{{ addslashes($autor['first_name']) }}'; lName = '{{ addslashes($autor['last_name']) }}'; bio = '{{ addslashes($autor['biography'] ?? '') }}'; nat = '{{ addslashes($autor['nationality'] ?? '') }}'; act = {{ $autor['is_active'] ? 1 : 0 }}; modalOpen = true"
                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg inline-block" title="Editar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>

                            <form action="{{ route('admin.autores.destroy', $autor['id']) }}" method="POST" class="inline" onsubmit="return confirm('¿Desea eliminar este autor?')">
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
                        <td colspan="6" class="p-8 text-center text-slate-400">No hay autores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODAL CREAR / EDITAR AUTOR -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div @click.away="modalOpen = false" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 max-w-md w-full shadow-2xl">
            <h3 class="text-base font-bold text-slate-900 mb-4" x-text="editMode ? 'Modificar Autor' : 'Nuevo Autor'"></h3>

            <form :action="editMode ? '{{ url('admin/autores') }}/' + authorId : '{{ route('admin.autores.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nombres</label>
                        <input type="text" name="first_name" x-model="fName" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Apellidos</label>
                        <input type="text" name="last_name" x-model="lName" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nacionalidad</label>
                    <input type="text" name="nationality" x-model="nat" placeholder="Ej. Peruana"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Biografía o Perfil</label>
                    <textarea name="biography" x-model="bio" rows="3"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-900 focus:border-purple-500"></textarea>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center space-x-2 text-xs text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" :checked="act == 1"
                            class="rounded text-purple-600 focus:ring-purple-500">
                        <span class="font-bold">Autor Activo</span>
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
