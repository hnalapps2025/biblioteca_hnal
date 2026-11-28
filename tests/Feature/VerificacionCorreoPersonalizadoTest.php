<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\TestCase;

class VerificacionCorreoPersonalizadoTest extends TestCase
{
    public function test_evento_registered_envia_notificacion_verify_email(): void
    {
        Notification::fake();

        $usuario = User::create([
            'name' => 'Ana Cecilia',
            'last_name' => 'Torres Vargas',
            'email' => 'ana.torres.' . Str::random(6) . '@institucion.gob.pe',
            'password' => Hash::make('Password123!'),
            'role' => 'LECTOR',
            'is_active' => true,
        ]);

        event(new Registered($usuario));

        Notification::assertSentTo($usuario, VerifyEmail::class);
    }

    public function test_correo_de_verificacion_contiene_personalizacion_institucional(): void
    {
        $usuario = User::create([
            'name' => 'Roberto Carlos',
            'last_name' => 'Alvarado Benítez',
            'email' => 'roberto.alvarado.' . Str::random(6) . '@institucion.gob.pe',
            'password' => Hash::make('Password123!'),
            'role' => 'LECTOR',
            'is_active' => true,
        ]);

        $notificacion = new VerifyEmail();
        $mail = $notificacion->toMail($usuario);

        $this->assertInstanceOf(MailMessage::class, $mail);
        $this->assertEquals(
            'Verificación de Correo Electrónico - ' . config('app.name'),
            $mail->subject
        );

        // Renderizado del HTML personalizado
        $htmlView = is_array($mail->view) ? $mail->view['html'] : $mail->view;
        $html = (string) view($htmlView, $mail->viewData)->render();

        // 1. Saludo personalizado con el nombre completo del usuario
        $this->assertStringContainsString('Estimado(a) Roberto Carlos Alvarado Benítez,', $html);

        // 2. Mensaje de bienvenida institucional y correo del usuario
        $this->assertStringContainsString('Le damos una cordial bienvenida a la <strong>Biblioteca del Hospital Nacional Arzobispo Loayza</strong>', $html);
        $this->assertStringContainsString($usuario->email, $html);

        // 3. Explicación de la importancia de la verificación
        $this->assertStringContainsString('¿Por qué es necesario verificar su correo?', $html);
        $this->assertStringContainsString('Para garantizar la seguridad de su cuenta y salvaguardar los accesos al acervo bibliográfico institucional', $html);
        $this->assertStringContainsString('PubMed (NCBI)', $html);

        // 4. Botón de acción con texto claro y enlace firmado válido
        $this->assertStringContainsString('Verificar Mi Correo Electrónico', $html);
        $this->assertStringContainsString(e($mail->viewData['url']), $html);

        // 5. Advertencia de seguridad para desestimar si no solicitó el registro
        $this->assertStringContainsString('Aviso de Seguridad:', $html);
        $this->assertStringContainsString('Si usted no solicitó la creación de esta cuenta en la Biblioteca del Hospital Nacional Arzobispo Loayza, puede desestimar este mensaje', $html);

        // 6. Despedida y pie de página institucional
        $this->assertStringContainsString('Biblioteca - Hospital Nacional Arzobispo Loayza', $html);
        $this->assertStringContainsString('Av. Alfonso Ugarte 848, Lima - Perú', $html);
        $this->assertStringContainsString('inicio_login.jpg', $html);
    }

    public function test_version_texto_plano_de_verificacion_contiene_datos_requeridos(): void
    {
        $usuario = User::create([
            'name' => 'Lucía',
            'last_name' => 'Mendoza Ríos',
            'email' => 'lucia.mendoza.' . Str::random(6) . '@institucion.gob.pe',
            'password' => Hash::make('Password123!'),
            'role' => 'LECTOR',
            'is_active' => true,
        ]);

        $notificacion = new VerifyEmail();
        $mail = $notificacion->toMail($usuario);

        $textView = is_array($mail->view) ? ($mail->view['text'] ?? null) : null;
        $this->assertNotNull($textView);

        $text = (string) view($textView, $mail->viewData)->render();

        $this->assertStringContainsString('Estimado(a) Lucía Mendoza Ríos,', $text);
        $this->assertStringContainsString($usuario->email, $text);
        $this->assertStringContainsString('HOSPITAL NACIONAL ARZOBISPO LOAYZA', $text);
        $this->assertStringContainsString($mail->viewData['url'], $text);
        $this->assertStringContainsString('AVISO DE SEGURIDAD', $text);
    }

    public function test_enlace_de_verificacion_en_correo_funciona_correctamente(): void
    {
        $email = 'verificacion.funcional.' . Str::random(6) . '@institucion.gob.pe';

        $usuario = User::create([
            'name' => 'Verificación',
            'last_name' => 'Prueba',
            'email' => $email,
            'password' => Hash::make('Password123!'),
            'role' => 'LECTOR',
            'is_active' => true,
            'email_verified_at' => null,
        ]);

        $this->assertFalse($usuario->hasVerifiedEmail());

        $notificacion = new VerifyEmail();
        $mail = $notificacion->toMail($usuario);

        $url = $mail->viewData['url'];
        $this->assertNotEmpty($url);

        // Simular que el usuario hace clic en el enlace firmado recibido por correo
        $response = $this->actingAs($usuario)->get($url);

        $response->assertRedirect(route('catalogo.index'));
        $this->assertTrue($usuario->fresh()->hasVerifiedEmail());
    }
}
