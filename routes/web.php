<?php

use App\Http\Controllers\Admin\AdminAuditoriaController;
use App\Http\Controllers\Admin\AdminAutorController;
use App\Http\Controllers\Admin\AdminBannerController;
use App\Http\Controllers\Admin\AdminCategoriaController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEditorialController;
use App\Http\Controllers\Admin\AdminGuiaController;
use App\Http\Controllers\Admin\AdminLectorController;
use App\Http\Controllers\Admin\AdminLibroController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\DescargaController;
use App\Http\Controllers\LibroDetalleController;
use App\Http\Controllers\PubMedController;
use App\Http\Controllers\VisorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas Públicas y de Autenticación
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');

    Route::get('/registro', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/registro', [RegisterController::class, 'register'])->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Verificación de Correo Electrónico
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'showNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Catálogo Digital Privado (Lectores y Administradores Autenticados y Activos)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'lector.activo'])->group(function () {
    Route::get('/', [CatalogoController::class, 'index'])->name('catalogo.index');
    Route::get('/catalogo', [CatalogoController::class, 'catalogo'])->name('catalogo.buscar');
    Route::get('/publicaciones/{slugOrId}', [LibroDetalleController::class, 'show'])->name('libros.show');

    // Visor Interactivo de Documentos
    Route::get('/visor/{id}', [VisorController::class, 'visor'])->name('libros.visor');
    Route::get('/stream/{id}', [VisorController::class, 'streamPdf'])->name('libros.stream');

    // Descargas Institucionales (Requisito 5.3: para todos los autenticados)
    Route::get('/libros/{id}/descargar', [DescargaController::class, 'descargarLibro'])->name('libros.descargar');
    Route::get('/guias/{id}/descargar', [DescargaController::class, 'descargarGuia'])->name('guias.descargar');

    // Perfil de Usuario
    Route::get('/perfil', [ProfileController::class, 'show'])->name('perfil.show');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/password', [ProfileController::class, 'updatePassword'])->name('perfil.password');

    // Módulo de Investigación Científica - PubMed (NCBI E-utilities)
    Route::prefix('investigacion/pubmed')->name('pubmed.')->group(function () {
        Route::get('/', [PubMedController::class, 'index'])->name('index');
        Route::get('/favoritos', [PubMedController::class, 'favoritos'])->name('favoritos');
        Route::post('/favorito', [PubMedController::class, 'toggleFavorite'])->name('favorite.toggle');
        Route::get('/{pmid}', [PubMedController::class, 'show'])->name('show');
        Route::get('/{pmid}/cita/{format?}', [PubMedController::class, 'exportCitation'])->name('cita');
    });
});

/*
|--------------------------------------------------------------------------
| Panel de Administración (Exclusivo Administrador Institucional)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Gestión de Libros y Publicaciones
    Route::resource('libros', AdminLibroController::class)->except(['show']);
    Route::post('/libros/{id}/retirar', [AdminLibroController::class, 'retirar'])->name('libros.retirar');
    Route::post('/libros/{id}/reactivar', [AdminLibroController::class, 'reactivar'])->name('libros.reactivar');

    // Gestión de Categorías
    Route::resource('categorias', AdminCategoriaController::class)->except(['create', 'show', 'edit']);

    // Gestión de Autores
    Route::resource('autores', AdminAutorController::class)->except(['create', 'show', 'edit']);

    // Gestión de Editoriales
    Route::resource('editoriales', AdminEditorialController::class)->except(['create', 'show', 'edit']);

    // Gestión de Banners
    Route::resource('banners', AdminBannerController::class)->except(['create', 'show', 'edit']);

    // Gestión de Guías Institucionales
    Route::resource('guias', AdminGuiaController::class)->except(['create', 'show', 'edit']);

    // Gestión de Lectores
    Route::get('/lectores', [AdminLectorController::class, 'index'])->name('lectores.index');
    Route::get('/lectores/{id}', [AdminLectorController::class, 'show'])->name('lectores.show');
    Route::post('/lectores/{id}/estado', [AdminLectorController::class, 'toggleStatus'])->name('lectores.estado');

    // Registro de Auditoría
    Route::get('/auditoria', [AdminAuditoriaController::class, 'index'])->name('auditoria.index');
});
