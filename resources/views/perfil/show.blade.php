@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="bg-slate-900 text-white py-8 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Mi Perfil de Usuario</h1>
        <p class="text-sm text-slate-400 mt-1">Administre sus datos personales, credenciales y consulte su historial.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Columna Izquierda: Tarjeta Resumen de Usuario -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 text-center shadow-sm">
                <div class="w-20 h-20 rounded-full bg-gradient-to-tr from-blue-700 to-cyan-500 text-white flex items-center justify-center font-bold text-2xl mx-auto mb-4 shadow-lg shadow-blue-500/20">
                    {{ strtoupper(substr($usuario->name, 0, 1)) }}
                </div>
                <h2 class="text-lg font-bold text-slate-900">{{ $usuario->full_name }}</h2>
                <p class="text-xs text-slate-500">{{ $usuario->email }}</p>

                <div class="mt-4 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $usuario->isAdmin() ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                    Perfil: {{ $usuario->role }}
                </div>

                <div class="mt-6 pt-6 border-t border-slate-100 text-left text-xs text-slate-500 space-y-2">
                    <div class="flex justify-between">
                        <span>Estado de Cuenta:</span>
                        <strong class="{{ $usuario->is_active ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $usuario->is_active ? 'Activa' : 'Suspendida' }}
                        </strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Correo Verificado:</span>
                        <strong class="{{ $usuario->hasVerifiedEmail() ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $usuario->hasVerifiedEmail() ? 'Verificado' : 'Pendiente' }}
                        </strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Miembro desde:</span>
                        <strong class="text-slate-800">{{ $usuario->created_at->format('d/m/Y') }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Último acceso:</span>
                        <strong class="text-slate-800">{{ $usuario->last_login_at ? $usuario->last_login_at->format('d/m/Y H:i') : 'Primer acceso' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Formularios de Edición -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Formulario Datos Personales -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-sm">
                <h3 class="text-base font-bold text-slate-900 mb-1">Información Personal</h3>
                <p class="text-xs text-slate-500 mb-6">Actualice sus nombres o correo electrónico institucional.</p>

                <form method="POST" action="{{ route('perfil.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nombres</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $usuario->name) }}" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                            @error('name')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="last_name" class="block text-xs font-semibold text-slate-700 mb-1">Apellidos</label>
                            <input id="last_name" type="text" name="last_name" value="{{ old('last_name', $usuario->last_name) }}" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                            @error('last_name')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Correo Electrónico</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $usuario->email) }}" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <p class="text-[11px] text-slate-400 mt-1">Nota: Si modifica su correo, deberá verificarlo nuevamente para ingresar al catálogo.</p>
                        @error('email')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-xs transition shadow-sm">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>

            <!-- Formulario Cambio de Contraseña -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-sm">
                <h3 class="text-base font-bold text-slate-900 mb-1">Seguridad y Contraseña</h3>
                <p class="text-xs text-slate-500 mb-6">Modifique su contraseña de acceso periódicamente por seguridad.</p>

                <form method="POST" action="{{ route('perfil.password') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-xs font-semibold text-slate-700 mb-1">Contraseña Actual</label>
                        <input id="current_password" type="password" name="current_password" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        @error('current_password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Nueva Contraseña (Mínimo 8 caracteres)</label>
                            <input id="password" type="password" name="password" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                            @error('password')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Confirmar Nueva Contraseña</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold px-5 py-2.5 rounded-xl text-xs transition shadow-sm">
                            Actualizar Contraseña
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
