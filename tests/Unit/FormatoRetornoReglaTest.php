<?php

namespace Tests\Unit;

use App\Services\AuditoriaService;
use App\Services\AuthService;
use App\Services\AutorService;
use App\Services\BannerService;
use App\Services\CategoriaService;
use App\Services\EditorialService;
use App\Services\EstadisticaService;
use App\Services\GuiaService;
use App\Services\IdiomaService;
use App\Services\LectorService;
use App\Services\LibroService;
use Tests\TestCase;

class FormatoRetornoReglaTest extends TestCase
{
    /**
     * Valida que una respuesta cumpla estrictamente la Regla #3 obligatoria.
     */
    protected function assertFormatoRespuestaValido(array $respuesta): void
    {
        $this->assertArrayHasKey('resultado', $respuesta, 'Debe incluir la clave resultado.');
        $this->assertArrayHasKey('mensaje', $respuesta, 'Debe incluir la clave mensaje.');
        $this->assertArrayHasKey('datos', $respuesta, 'Debe incluir la clave datos.');

        $this->assertIsBool($respuesta['resultado'], 'La clave resultado debe ser booleana.');
        $this->assertIsString($respuesta['mensaje'], 'La clave mensaje debe ser una cadena.');
    }

    public function test_servicio_libros_cumple_formato_retorno(): void
    {
        $service = app(LibroService::class);

        $respCatalogo = $service->obtenerCatalogo([]);
        $this->assertFormatoRespuestaValido($respCatalogo);

        $respDestacados = $service->obtenerDestacados(3);
        $this->assertFormatoRespuestaValido($respDestacados);

        $respRecientes = $service->obtenerRecientes(3);
        $this->assertFormatoRespuestaValido($respRecientes);

        $respInexistente = $service->obtenerPorId(999999);
        $this->assertFormatoRespuestaValido($respInexistente);
        $this->assertFalse($respInexistente['resultado']);
    }

    public function test_servicio_categorias_cumple_formato_retorno(): void
    {
        $service = app(CategoriaService::class);
        $resp = $service->obtenerTodas();
        $this->assertFormatoRespuestaValido($resp);
        $this->assertTrue($resp['resultado']);
    }

    public function test_servicio_autores_cumple_formato_retorno(): void
    {
        $service = app(AutorService::class);
        $resp = $service->obtenerTodos();
        $this->assertFormatoRespuestaValido($resp);
    }

    public function test_servicio_editoriales_cumple_formato_retorno(): void
    {
        $service = app(EditorialService::class);
        $resp = $service->obtenerTodas();
        $this->assertFormatoRespuestaValido($resp);
    }

    public function test_servicio_idiomas_cumple_formato_retorno(): void
    {
        $service = app(IdiomaService::class);
        $resp = $service->obtenerTodos();
        $this->assertFormatoRespuestaValido($resp);
    }

    public function test_servicio_banners_cumple_formato_retorno(): void
    {
        $service = app(BannerService::class);
        $resp = $service->obtenerVigentes();
        $this->assertFormatoRespuestaValido($resp);
    }

    public function test_servicio_guias_cumple_formato_retorno(): void
    {
        $service = app(GuiaService::class);
        $resp = $service->obtenerPublicas();
        $this->assertFormatoRespuestaValido($resp);
    }

    public function test_servicio_lectores_cumple_formato_retorno(): void
    {
        $service = app(LectorService::class);
        $resp = $service->obtenerLectores([]);
        $this->assertFormatoRespuestaValido($resp);
    }

    public function test_servicio_estadisticas_cumple_formato_retorno(): void
    {
        $service = app(EstadisticaService::class);
        $resp = $service->obtenerMetricasDashboard();
        $this->assertFormatoRespuestaValido($resp);
    }

    public function test_servicio_auditoria_cumple_formato_retorno(): void
    {
        $service = app(AuditoriaService::class);
        $resp = $service->obtenerLogs();
        $this->assertFormatoRespuestaValido($resp);
    }

    public function test_servicio_auth_credenciales_invalidas_cumple_formato_retorno(): void
    {
        $service = app(AuthService::class);
        $resp = $service->iniciarSesion('correo.inexistente@institucion.gob.pe', 'clave_falsa');
        $this->assertFormatoRespuestaValido($resp);
        $this->assertFalse($resp['resultado']);
    }
}
