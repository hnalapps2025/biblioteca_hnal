<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Tests\TestCase;

class CatalogoYDescargasTest extends TestCase
{
    protected function getLector(): User
    {
        return User::where('role', 'LECTOR')->whereNotNull('email_verified_at')->first();
    }

    public function test_usuario_no_autenticado_es_redirigido_al_login_desde_el_catalogo(): void
    {
        $response = $this->get(route('catalogo.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_lector_autenticado_puede_ver_portada_del_catalogo(): void
    {
        $lector = $this->getLector();

        $response = $this->actingAs($lector)->get(route('catalogo.index'));
        $response->assertStatus(200);
        $response->assertSee('Biblioteca Digital');
        $response->assertSee('Publicaciones Destacadas');
    }

    public function test_busqueda_por_titulo_y_palabra_clave(): void
    {
        $lector = $this->getLector();

        $response = $this->actingAs($lector)->get(route('catalogo.buscar', ['q' => 'Fisiología']));
        $response->assertStatus(200);
        $response->assertSee('Manual de Procedimientos en Medicina de Altura');
    }

    public function test_busqueda_por_categoria(): void
    {
        $lector = $this->getLector();
        $categoria = Category::where('slug', 'medicina-clinica')->first();

        $response = $this->actingAs($lector)->get(route('catalogo.buscar', ['categoria' => $categoria->id]));
        $response->assertStatus(200);
        $response->assertSee('Se encontraron');
    }

    public function test_visualizacion_de_ficha_de_libro(): void
    {
        $lector = $this->getLector();
        $libro = Book::where('status', 'ACTIVO')->first();

        $response = $this->actingAs($lector)->get(route('libros.show', $libro->slug));
        $response->assertStatus(200);
        $response->assertSee($libro->title);
        $response->assertSee('Ficha Técnica de Publicación');
    }

    public function test_acceso_al_visor_de_documentos(): void
    {
        $lector = $this->getLector();
        $libro = Book::where('status', 'ACTIVO')->first();

        $response = $this->actingAs($lector)->get(route('libros.visor', $libro->id));
        $response->assertStatus(200);
        $response->assertSee('Visor:');
        $response->assertSee('pdf-render');
    }

    public function test_transmision_autenticada_de_pdf_stream(): void
    {
        $lector = $this->getLector();
        $libro = Book::where('status', 'ACTIVO')->first();

        $response = $this->actingAs($lector)->get(route('libros.stream', $libro->id));
        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_descarga_autorizada_de_libro_y_registro_en_log(): void
    {
        $lector = $this->getLector();
        $libro = Book::where('status', 'ACTIVO')->first();
        $descargasIniciales = $libro->downloads_count;

        $response = $this->actingAs($lector)->get(route('libros.descargar', $libro->id));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');

        $libro->refresh();
        $this->assertEquals($descargasIniciales + 1, $libro->downloads_count);

        $this->assertDatabaseHas('download_logs', [
            'user_id' => $lector->id,
            'downloadable_type' => 'Book',
            'downloadable_id' => $libro->id,
        ]);
    }
}
