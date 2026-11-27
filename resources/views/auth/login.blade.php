@extends('layouts.guest')

@section('title', 'Iniciar Sesión')
@section('container_max_w', 'max-w-4xl')

@section('custom_header')
{{-- Encabezado integrado en la tarjeta con portada --}}
@endsection

@section('content')
<div class="bg-slate-800/90 backdrop-blur-xl border border-slate-700/80 rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-12">
    <!-- COLUMNA IZQUIERDA: PORTADA INSTITUCIONAL CON IMAGEN -->
    <div class="relative md:col-span-5 lg:col-span-6 min-h-[220px] md:min-h-[520px] bg-slate-950 flex flex-col justify-between overflow-hidden group">
        <!-- Imagen de portada cargada -->
        <img src="{{ asset('images/portada.png') }}"
             alt="Portada Biblioteca Digital Institucional"
             class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">

        <!-- Capa de gradiente para contraste y legibilidad -->
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-slate-900/30"></div>

        <!-- Contenido superior sobre la portada -->
        <div class="relative z-10 p-6 sm:p-8">
            <div class="inline-flex items-center space-x-2.5 px-3 py-1.5 rounded-full bg-slate-900/80 backdrop-blur-md border border-white/10 text-white shadow-lg">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-xs font-semibold tracking-wide">Repositorio Institucional</span>
            </div>
        </div>

        <!-- Contenido inferior sobre la portada -->
        <div class="relative z-10 p-6 sm:p-8 bg-gradient-to-t from-slate-950 via-slate-950/80 to-transparent">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 via-blue-500 to-cyan-400 flex items-center justify-center text-white shadow-lg shadow-blue-500/30 mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight leading-tight">
                Biblioteca Digital
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1 leading-relaxed">
                Acceso seguro a publicaciones médicas, libros digitales y el módulo científico oficial de PubMed (NCBI).
            </p>

            <div class="mt-4 hidden sm:flex items-center gap-2 text-[11px] text-cyan-300 font-medium">
                <svg class="w-3.5 h-3.5 text-cyan-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                <span>Plataforma Oficial Hospitalaria</span>
            </div>
        </div>
    </div>

    <!-- COLUMNA DERECHA: FORMULARIO DE ACCESO -->
    <div class="md:col-span-7 lg:col-span-6 p-6 sm:p-10 flex flex-col justify-between">
        <div>
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-white tracking-tight">Acceso a la Biblioteca</h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Ingrese sus credenciales para acceder al fondo bibliográfico y publicaciones.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Correo Electrónico -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Correo Electrónico</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path>
                            </svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full bg-slate-900/90 border border-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-white rounded-xl pl-11 pr-4 py-2.5 text-sm transition placeholder-slate-500"
                            placeholder="usuario@institucion.gob.pe">
                    </div>
                    @error('email')
                        <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input id="password" type="password" name="password" required
                            class="w-full bg-slate-900/90 border border-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-white rounded-xl pl-11 pr-4 py-2.5 text-sm transition placeholder-slate-500"
                            placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Recordar sesión -->
                <div class="flex items-center justify-between text-sm py-1">
                    <label class="flex items-center cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-slate-900 border-slate-700 text-blue-600 focus:ring-blue-500 focus:ring-offset-slate-900">
                        <span class="ml-2 text-xs text-slate-300">Recordar sesión</span>
                    </label>
                </div>

                <!-- Botón de Envío -->
                <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-semibold py-3 px-4 rounded-xl shadow-lg shadow-blue-600/30 transition duration-200 transform hover:-translate-y-0.5 active:translate-y-0 text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Ingresar a la Plataforma</span>
                </button>
            </form>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-700/70 text-center">
            <p class="text-xs text-slate-400">
                ¿Aún no dispone de una cuenta de lector?
                <a href="{{ route('register') }}" class="text-blue-400 font-semibold hover:text-blue-300 hover:underline transition ml-1">Regístrese aquí</a>
            </p>
        </div>
    </div>
</div>
@endsection
