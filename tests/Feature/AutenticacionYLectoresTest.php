<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AuthService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AutenticacionYLectoresTest extends TestCase
{
    public function test_lector_puede_registrarse_correctamente(): void
    {
        $email = 'lector.nuevo.' . Str::random(6) . '@institucion.gob.pe';

        $response = $this->post(route('register'), [
            'name' => 'Manuel',
            'last_name' => 'Gómez',
            'email' => $email,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('verification.notice'));

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'role' => 'LECTOR',
            'is_active' => true,
        ]);
    }

    public function test_no_se_permite_registro_con_correo_duplicado(): void
    {
        $email = 'lector@institucion.gob.pe';

        $response = $this->post(route('register'), [
            'name' => 'Duplicado',
            'last_name' => 'Prueba',
            'email' => $email,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_vista_login_muestra_portada_institucional(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('portada.png');
        $response->assertSee('Hospital Nacional Arzobispo Loayza');
        $response->assertSee('Acceso a la Biblioteca');
    }

    public function test_inicio_de_sesion_correcto(): void
    {
        $response = $this->post(route('login'), [
            'email' => 'lector@institucion.gob.pe',
            'password' => 'Password123!',
        ]);

        $response->assertRedirect(route('catalogo.index'));
        $this->assertAuthenticated();
    }

    public function test_bloqueo_por_intentos_fallidos_reiterados(): void
    {
        $authService = app(AuthService::class);
        $testEmail = 'bloqueo.test.' . Str::random(5) . '@institucion.gob.pe';

        $usuario = User::create([
            'name' => 'Test',
            'last_name' => 'Bloqueo',
            'email' => $testEmail,
            'password' => Hash::make('CorrectPassword123!'),
            'role' => 'LECTOR',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Simular 5 intentos fallidos
        for ($i = 1; $i <= 5; $i++) {
            $resp = $authService->iniciarSesion($testEmail, 'WrongPassword!');
            $this->assertFalse($resp['resultado']);
        }

        $usuario->refresh();
        $this->assertNotNull($usuario->lockout_until);
        $this->assertTrue($usuario->lockout_until->isFuture());

        // El siguiente intento debe reportar bloqueo
        $respBloqueado = $authService->iniciarSesion($testEmail, 'WrongPassword!');
        $this->assertFalse($respBloqueado['resultado']);
        $this->assertStringContainsString('bloqueada', $respBloqueado['mensaje']);
    }

    public function test_lector_no_puede_acceder_al_panel_administrativo(): void
    {
        $lector = User::where('role', 'LECTOR')->first();

        $response = $this->actingAs($lector)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_administrador_puede_acceder_al_panel_administrativo(): void
    {
        $admin = User::where('role', 'ADMINISTRADOR')->first();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Tablero de Control');
    }

    public function test_actualizacion_de_perfil_de_usuario(): void
    {
        $lector = User::where('role', 'LECTOR')->first();

        $response = $this->actingAs($lector)->put(route('perfil.update'), [
            'name' => 'Carlos Alberto',
            'last_name' => 'Mendoza Silva',
            'email' => $lector->email,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $lector->id,
            'name' => 'Carlos Alberto',
        ]);
    }
}
