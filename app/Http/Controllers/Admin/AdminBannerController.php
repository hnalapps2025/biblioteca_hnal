<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BannerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminBannerController extends Controller
{
    protected BannerService $bannerService;

    public function __construct(BannerService $bannerService)
    {
        $this->bannerService = $bannerService;
    }

    public function index(): View
    {
        $respuesta = $this->bannerService->obtenerTodos();

        return view('admin.banners.index', [
            'banners' => $respuesta['datos'] ?? [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'location' => ['required', 'string', 'in:HOME_PRINCIPAL,CATALOGO_HEADER'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['required', 'image', 'max:5120'],
        ], [
            'title.required' => 'El título del banner es obligatorio.',
            'image.required' => 'Debe adjuntar una imagen para el banner.',
        ]);

        $respuesta = $this->bannerService->crear(
            $datos,
            $request->file('image'),
            Auth::id()
        );

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $datos = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'location' => ['required', 'string', 'in:HOME_PRINCIPAL,CATALOGO_HEADER'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $respuesta = $this->bannerService->actualizar(
            $id,
            $datos,
            $request->file('image'),
            Auth::id()
        );

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $respuesta = $this->bannerService->eliminar($id, Auth::id());

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }
}
