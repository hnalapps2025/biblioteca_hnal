@extends('layouts.guest')

@section('title', 'Registro de Lector')

@section('content')
<div class="bg-slate-800/80 backdrop-blur-xl border border-slate-700/80 rounded-2xl p-6 sm:p-8 shadow-2xl">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-white">Registro de Nuevo Lector</h2>
        <p class="text-sm text-slate-400 mt-1">Cree su cuenta para consultar publicaciones y documentos institucionales.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Nombres</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full bg-slate-900/90 border border-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-white rounded-xl px-3.5 py-2.5 text-sm transition placeholder-slate-500"
                    placeholder="Juan">
                @error('name')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="last_name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Apellidos</label>
                <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" required
                    class="w-full bg-slate-900/90 border border-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-white rounded-xl px-3.5 py-2.5 text-sm transition placeholder-slate-500"
                    placeholder="Pérez">
                @error('last_name')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Correo Electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                class="w-full bg-slate-900/90 border border-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-white rounded-xl px-3.5 py-2.5 text-sm transition placeholder-slate-500"
                placeholder="juan.perez@institucion.gob.pe">
            @error('email')
                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Contraseña (Mínimo 8 caracteres)</label>
            <input id="password" type="password" name="password" required
                class="w-full bg-slate-900/90 border border-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-white rounded-xl px-3.5 py-2.5 text-sm transition placeholder-slate-500"
                placeholder="••••••••">
            @error('password')
                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Confirmar Contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                class="w-full bg-slate-900/90 border border-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-white rounded-xl px-3.5 py-2.5 text-sm transition placeholder-slate-500"
                placeholder="••••••••">
        </div>

        <div class="pt-1">
            <label class="flex items-start cursor-pointer select-none">
                <input type="checkbox" name="terms" required class="w-4 h-4 mt-0.5 rounded bg-slate-900 border-slate-700 text-blue-600 focus:ring-blue-500 focus:ring-offset-slate-900">
                <span class="ml-2.5 text-xs text-slate-300 leading-relaxed">
                    Acepto los términos y condiciones de uso de la Biblioteca Hospital Nacional Arzobispo Loayza y las políticas de confidencialidad de la información.
                </span>
            </label>
            @error('terms')
                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-semibold py-2.5 px-4 rounded-xl shadow-lg shadow-blue-600/30 transition duration-200 transform hover:-translate-y-0.5 active:translate-y-0 text-sm mt-2">
            Registrar mi Cuenta de Lector
        </button>
    </form>

    <div class="mt-6 pt-6 border-t border-slate-700/70 text-center">
        <p class="text-xs text-slate-400">
            ¿Ya tiene una cuenta registrada?
            <a href="{{ route('login') }}" class="text-blue-400 font-semibold hover:text-blue-300 hover:underline transition">Inicie sesión aquí</a>
        </p>
    </div>
</div>
@endsection
