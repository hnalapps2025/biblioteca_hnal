@extends('layouts.admin')

@section('title', 'Nuevo Libro')
@section('page_title', 'Registrar Nueva Publicación Digital')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-10 shadow-sm">
        <div class="mb-8 pb-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Formulario de Registro de Publicación</h2>
                <p class="text-xs text-slate-500 mt-0.5">El archivo PDF se almacenará de manera protegida en almacenamiento privado.</p>
            </div>
            <a href="{{ route('admin.libros.index') }}" class="text-xs text-slate-500 hover:text-slate-800 font-semibold flex items-center">
                &larr; Volver al listado
            </a>
        </div>

        <form action="{{ route('admin.libros.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- TÍTULO -->
            <div>
                <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Título de la Publicación <span class="text-red-500">*</span>
                </label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 placeholder-slate-400"
                    placeholder="Ej. Guía Práctica de Gestión Hospitalaria y Calidad en Salud">
                @error('title')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- SINOPSIS / RESUMEN -->
            <div>
                <label for="synopsis" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Sinopsis o Resumen Descriptivo
                </label>
                <textarea id="synopsis" name="synopsis" rows="4"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 placeholder-slate-400"
                    placeholder="Describa el contenido, alcance y objetivos de la publicación...">{{ old('synopsis') }}</textarea>
                @error('synopsis')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- AUTORES Y CATEGORÍAS (RELACIONES) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Autores Asociados
                    </label>
                    <div class="max-h-48 overflow-y-auto bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-2">
                        @foreach($autores as $autor)
                            <label class="flex items-center space-x-2 text-xs text-slate-700 cursor-pointer hover:bg-slate-100 p-1 rounded-lg">
                                <input type="checkbox" name="autores[]" value="{{ $autor['id'] }}"
                                    {{ in_array($autor['id'], old('autores', [])) ? 'checked' : '' }}
                                    class="rounded text-purple-600 focus:ring-purple-500">
                                <span>{{ $autor['last_name'] }}, {{ $autor['first_name'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Categorías Temáticas
                    </label>
                    <div class="max-h-48 overflow-y-auto bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-2">
                        @foreach($categorias as $categoria)
                            <label class="flex items-center space-x-2 text-xs text-slate-700 cursor-pointer hover:bg-slate-100 p-1 rounded-lg">
                                <input type="checkbox" name="categorias[]" value="{{ $categoria['id'] }}"
                                    {{ in_array($categoria['id'], old('categorias', [])) ? 'checked' : '' }}
                                    class="rounded text-purple-600 focus:ring-purple-500">
                                <span>{{ $categoria['name'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- EDITORIAL, IDIOMA, AÑO, ISBN -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                <div>
                    <label for="publisher_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Editorial</label>
                    <select id="publisher_id" name="publisher_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-800 focus:border-purple-500">
                        <option value="">Seleccione Editorial</option>
                        @foreach($editoriales as $ed)
                            <option value="{{ $ed['id'] }}" {{ old('publisher_id') == $ed['id'] ? 'selected' : '' }}>
                                {{ $ed['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="language_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Idioma</label>
                    <select id="language_id" name="language_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-800 focus:border-purple-500">
                        <option value="">Seleccione Idioma</option>
                        @foreach($idiomas as $idm)
                            <option value="{{ $idm['id'] }}" {{ old('language_id') == $idm['id'] ? 'selected' : '' }}>
                                {{ $idm['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="publication_year" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Año Publicación</label>
                    <input id="publication_year" type="number" name="publication_year" value="{{ old('publication_year') }}" placeholder="Ej. 2024"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-800 focus:border-purple-500">
                </div>

                <div>
                    <label for="isbn" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">ISBN / Código</label>
                    <input id="isbn" type="text" name="isbn" value="{{ old('isbn') }}" placeholder="978-..."
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-800 focus:border-purple-500">
                </div>
            </div>

            <!-- TIPO, PÁGINAS, ESTADO, DESTACADO -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                <div>
                    <label for="document_type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tipo de Documento</label>
                    <select id="document_type" name="document_type" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-800 focus:border-purple-500">
                        <option value="LIBRO" {{ old('document_type') === 'LIBRO' ? 'selected' : '' }}>Libro</option>
                        <option value="DOCUMENTO" {{ old('document_type') === 'DOCUMENTO' ? 'selected' : '' }}>Documento Técnico</option>
                        <option value="GUIA" {{ old('document_type') === 'GUIA' ? 'selected' : '' }}>Guía Oficial</option>
                        <option value="REVISTA" {{ old('document_type') === 'REVISTA' ? 'selected' : '' }}>Revista Científica</option>
                        <option value="INVESTIGACION" {{ old('document_type') === 'INVESTIGACION' ? 'selected' : '' }}>Investigación</option>
                    </select>
                </div>

                <div>
                    <label for="page_count" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">N° de Páginas</label>
                    <input id="page_count" type="number" name="page_count" value="{{ old('page_count') }}" placeholder="Ej. 240"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-800 focus:border-purple-500">
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Estado</label>
                    <select id="status" name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-800 focus:border-purple-500">
                        <option value="ACTIVO" {{ old('status', 'ACTIVO') === 'ACTIVO' ? 'selected' : '' }}>ACTIVO (Público)</option>
                        <option value="BORRADOR" {{ old('status') === 'BORRADOR' ? 'selected' : '' }}>BORRADOR (Oculto)</option>
                        <option value="RETIRADO" {{ old('status') === 'RETIRADO' ? 'selected' : '' }}>RETIRADO</option>
                    </select>
                </div>

                <div class="flex items-center pt-6">
                    <label class="flex items-center space-x-2 text-xs text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                            class="rounded text-purple-600 focus:ring-purple-500">
                        <span class="font-bold">Publicación Destacada</span>
                    </label>
                </div>
            </div>

            <!-- PALABRAS CLAVE -->
            <div>
                <label for="keywords_text" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Palabras Clave (Separadas por comas)
                </label>
                <input id="keywords_text" type="text" name="keywords_text" value="{{ old('keywords_text') }}"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-900 focus:border-purple-500"
                    placeholder="salud, gestión, epidemiología, calidad, investigación">
            </div>

            <!-- ARCHIVOS (PORTADA Y PDF) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                <div>
                    <label for="cover" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Imagen de Portada (Opcional)
                    </label>
                    <input id="cover" type="file" name="cover" accept="image/jpeg,image/png,image/webp"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300">
                    <p class="text-[11px] text-slate-400 mt-1">Formatos admitidos: JPEG, PNG, WEBP (Máx. 5 MB).</p>
                    @error('cover')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="document" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Documento Digital PDF <span class="text-red-500">*</span>
                    </label>
                    <input id="document" type="file" name="document" accept="application/pdf" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-100 file:text-purple-700 hover:file:bg-purple-200">
                    <p class="text-[11px] text-slate-400 mt-1">Exclusivamente archivo PDF protegido (Máx. 50 MB).</p>
                    @error('document')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-6 border-t border-slate-200 flex justify-end space-x-3">
                <a href="{{ route('admin.libros.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50 transition">
                    Cancelar
                </a>
                <button type="submit" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-500 hover:to-blue-500 text-white font-bold px-6 py-2.5 rounded-xl text-xs shadow-md shadow-purple-600/25 transition">
                    Registrar Publicación
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
