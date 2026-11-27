@extends('layouts.guest')

@section('title', 'Verificación de Correo')

@section('content')
<div class="bg-slate-800/80 backdrop-blur-xl border border-slate-700/80 rounded-2xl p-6 sm:p-8 shadow-2xl text-center">
    <div class="w-16 h-16 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 mx-auto flex items-center justify-center mb-4">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
        </svg>
    </div>

    <h2 class="text-xl font-bold text-white mb-2">Verificación de Correo Electrónico</h2>
    <p class="text-sm text-slate-300 leading-relaxed mb-6">
        Por políticas institucionales de seguridad, es indispensable confirmar su dirección de correo electrónico (<strong class="text-white">{{ auth()->user()->email }}</strong>) antes de acceder al catálogo digital privado.
    </p>

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-500 text-white font-medium py-2.5 px-4 rounded-xl text-sm transition shadow-lg shadow-blue-600/20">
                Reenviar Correo de Verificación
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-slate-400 hover:text-slate-200 text-xs py-2 transition">
                Cerrar sesión e ingresar con otra cuenta
            </button>
        </form>
    </div>
</div>
@endsection
