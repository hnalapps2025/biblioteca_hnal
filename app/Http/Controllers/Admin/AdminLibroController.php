<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Services\AutorService;
use App\Services\CategoriaService;
use App\Services\EditorialService;
use App\Services\IdiomaService;
use App\Services\LibroService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminLibroController extends Controller
{
    protected LibroService $libroService;
    protected CategoriaService $categoriaService;
    protected AutorService $autorService;
    protected EditorialService $editorialService;
    protected IdiomaService $idiomaService;

    public function __construct(
        LibroService $libroService,
        CategoriaService $categoriaService,
        AutorService $autorService,
        EditorialService $editorialService,
        IdiomaService $idiomaService
    ) {
        $this->libroService = $libroService;
        $this->categoriaService = $categoriaService;
        $this->autorService = $autorService;
        $this->editorialService = $editorialService;
        $this->idiomaService = $idiomaService;
    }

    public function index(Request $request): View
    {
        $query = Book::with(['authors', 'categories', 'publisher', 'language'])->orderByDesc('created_at');

        if ($request->filled('q')) {
            $termino = trim($request->q);
            $query->where(function ($q) use ($termino) {
                $q->where('title', 'like', "%{$termino}%")
                  ->orWhere('isbn', 'like', "%{$termino}%");
            });
        }

        if ($request->filled('estado')) {
            $query->where('status', $request->estado);
        }

        if ($request->filled('categoria')) {
            $catId = (int) $request->categoria;
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $catId));
        }

        $libros = $query->paginate(15);
        $categorias = $this->categoriaService->obtenerTodas(false)['datos'] ?? [];

        return view('admin.libros.index', [
            'libros' => $libros,
            'categorias' => $categorias,
            'filtros' => $request->only(['q', 'estado', 'categoria']),
        ]);
    }

    public function create(): View
    {
        return view('admin.libros.create', [
            'categorias' => $this->categoriaService->obtenerTodas(true)['datos'] ?? [],
            'autores' => $this->autorService->obtenerTodos(true)['datos'] ?? [],
            'editoriales' => $this->editorialService->obtenerTodas(true)['datos'] ?? [],
            'idiomas' => $this->idiomaService->obtenerTodos(true)['datos'] ?? [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'synopsis' => ['nullable', 'string'],
            'publisher_id' => ['nullable', 'exists:publishers,id'],
            'language_id' => ['nullable', 'exists:languages,id'],
            'publication_year' => ['nullable', 'integer', 'min:1500', 'max:' . (date('Y') + 1)],
            'isbn' => ['nullable', 'string', 'max:50'],
            'page_count' => ['nullable', 'integer', 'min:1'],
            'document_type' => ['required', 'string', 'in:LIBRO,DOCUMENTO,GUIA,REVISTA,INVESTIGACION'],
            'status' => ['required', 'string', 'in:BORRADOR,ACTIVO,RETIRADO'],
            'is_featured' => ['nullable', 'boolean'],
            'autores' => ['nullable', 'array'],
            'autores.*' => ['exists:authors,id'],
            'categorias' => ['nullable', 'array'],
            'categorias.*' => ['exists:categories,id'],
            'keywords_text' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'document' => ['required', 'file', 'mimes:pdf', 'max:51200'],
        ], [
            'title.required' => 'El título de la publicación es obligatorio.',
            'document.required' => 'Debe adjuntar el archivo PDF de la publicación.',
            'document.mimes' => 'El documento debe ser exclusivamente un archivo en formato PDF.',
            'document.max' => 'El documento PDF no puede superar los 50 MB.',
            'cover.image' => 'La portada debe ser una imagen válida (JPEG, PNG o WEBP).',
        ]);

        $respuesta = $this->libroService->crear(
            $datos,
            $request->file('cover'),
            $request->file('document'),
            Auth::id()
        );

        if (!$respuesta['resultado']) {
            return back()->withInput()->with('alerta', [
                'tipo' => 'danger',
                'mensaje' => $respuesta['mensaje'],
            ]);
        }

        return redirect()->route('admin.libros.index')->with('alerta', [
            'tipo' => 'success',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function edit(int $id): View
    {
        $respuesta = $this->libroService->obtenerPorId($id);

        if (!$respuesta['resultado'] || empty($respuesta['datos']['libro'])) {
            abort(404, 'Publicación no encontrada.');
        }

        return view('admin.libros.edit', [
            'libro' => $respuesta['datos']['libro'],
            'categorias' => $this->categoriaService->obtenerTodas(false)['datos'] ?? [],
            'autores' => $this->autorService->obtenerTodos(false)['datos'] ?? [],
            'editoriales' => $this->editorialService->obtenerTodas(false)['datos'] ?? [],
            'idiomas' => $this->idiomaService->obtenerTodos(false)['datos'] ?? [],
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $datos = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'synopsis' => ['nullable', 'string'],
            'publisher_id' => ['nullable', 'exists:publishers,id'],
            'language_id' => ['nullable', 'exists:languages,id'],
            'publication_year' => ['nullable', 'integer', 'min:1500', 'max:' . (date('Y') + 1)],
            'isbn' => ['nullable', 'string', 'max:50'],
            'page_count' => ['nullable', 'integer', 'min:1'],
            'document_type' => ['required', 'string', 'in:LIBRO,DOCUMENTO,GUIA,REVISTA,INVESTIGACION'],
            'status' => ['required', 'string', 'in:BORRADOR,ACTIVO,RETIRADO'],
            'is_featured' => ['nullable', 'boolean'],
            'autores' => ['nullable', 'array'],
            'autores.*' => ['exists:authors,id'],
            'categorias' => ['nullable', 'array'],
            'categorias.*' => ['exists:categories,id'],
            'keywords_text' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'document' => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
        ]);

        $respuesta = $this->libroService->actualizar(
            $id,
            $datos,
            $request->file('cover'),
            $request->file('document'),
            Auth::id()
        );

        if (!$respuesta['resultado']) {
            return back()->withInput()->with('alerta', [
                'tipo' => 'danger',
                'mensaje' => $respuesta['mensaje'],
            ]);
        }

        return redirect()->route('admin.libros.index')->with('alerta', [
            'tipo' => 'success',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function retirar(int $id): RedirectResponse
    {
        $respuesta = $this->libroService->retirar($id, Auth::id());

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function reactivar(int $id): RedirectResponse
    {
        $respuesta = $this->libroService->reactivar($id, Auth::id());

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $respuesta = $this->libroService->eliminar($id, Auth::id());

        return redirect()->route('admin.libros.index')->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }
}
